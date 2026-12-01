<?php

namespace App\Services;

use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CarImageService
{
    public const MAX_IMAGES = 10;

    public const MAX_FILE_KILOBYTES = 5120;

    /**
     * @return array<string, mixed>
     */
    public static function storeImageRules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1', 'max:'.self::MAX_IMAGES],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp,gif', 'max:'.self::MAX_FILE_KILOBYTES],
            'primary_new_index' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function updateImageRules(Car $car): array
    {
        return [
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp,gif', 'max:'.self::MAX_FILE_KILOBYTES],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => [
                'integer',
                Rule::exists('car_images', 'id')->where('car_id', $car->id),
            ],
            'primary_image_id' => [
                'nullable',
                'integer',
                Rule::exists('car_images', 'id')->where('car_id', $car->id),
            ],
            'primary_new_index' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @param  array<int, UploadedFile>|null  $files
     */
    public function attachOnCreate(Car $car, ?array $files, ?int $primaryNewIndex = null): void
    {
        $files = array_values($files ?? []);

        if ($files === []) {
            return;
        }

        if (count($files) > self::MAX_IMAGES) {
            throw ValidationException::withMessages([
                'images' => ['You may upload at most '.self::MAX_IMAGES.' images per car.'],
            ]);
        }

        $storedPaths = [];
        try {
            foreach ($files as $file) {
                $storedPaths[] = $file->store('images', 'public');
            }

            DB::transaction(function () use ($car, $storedPaths, $primaryNewIndex) {
                $createdIds = [];
                $position = 1;
                foreach ($storedPaths as $path) {
                    $image = $car->images()->create([
                        'image_path' => $path,
                        'position' => $position++,
                    ]);
                    $createdIds[] = $image->id;
                }

                $primaryIndex = $primaryNewIndex ?? 0;
                $primaryIndex = min(max(0, $primaryIndex), count($createdIds) - 1);
                $this->setPrimaryById($car, $createdIds[$primaryIndex]);
            });
        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }
    }

    /**
     * @param  array<int, UploadedFile>|null  $files
     * @param  array<int, int>|null  $removeIds
     */
    public function syncOnUpdate(
        Car $car,
        ?array $files,
        ?array $removeIds,
        ?int $primaryImageId,
        ?int $primaryNewIndex = null,
    ): void {
        $files = array_values($files ?? []);
        $removeIds = array_values(array_unique(array_map('intval', $removeIds ?? [])));

        $remainingCount = $car->images()->whereNotIn('id', $removeIds)->count();
        $newCount = count($files);

        if ($remainingCount + $newCount > self::MAX_IMAGES) {
            throw ValidationException::withMessages([
                'images' => ['You may have at most '.self::MAX_IMAGES.' images per car.'],
            ]);
        }

        $pathsToDeleteAfterDb = [];
        $newPaths = [];

        try {
            foreach ($files as $file) {
                $newPaths[] = $file->store('images', 'public');
            }

            DB::transaction(function () use ($car, $removeIds, $newPaths, $primaryImageId, $primaryNewIndex, &$pathsToDeleteAfterDb) {
                if ($removeIds !== []) {
                    $toRemove = $car->images()->whereIn('id', $removeIds)->get();
                    foreach ($toRemove as $image) {
                        $pathsToDeleteAfterDb[] = $image->image_path;
                        $image->delete();
                    }
                }

                $startPosition = (int) $car->images()->max('position') + 1;
                foreach ($newPaths as $offset => $path) {
                    $car->images()->create([
                        'image_path' => $path,
                        'position' => $startPosition + $offset,
                    ]);
                }

                if ($primaryImageId !== null) {
                    $this->setPrimaryById($car, $primaryImageId);
                } elseif ($newPaths !== [] && $primaryNewIndex !== null) {
                    $newImages = $car->images()
                        ->orderByDesc('id')
                        ->limit(count($newPaths))
                        ->get()
                        ->reverse()
                        ->values();
                    $target = $newImages->get(min(max(0, $primaryNewIndex), $newImages->count() - 1));
                    if ($target !== null) {
                        $this->setPrimaryById($car, $target->id);
                    }
                }
            });

            foreach ($pathsToDeleteAfterDb as $path) {
                Storage::disk('public')->delete($path);
            }
        } catch (\Throwable $e) {
            foreach ($newPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }
    }

    private function setPrimaryById(Car $car, int $imageId): void
    {
        /** @var CarImage|null $primary */
        $primary = $car->images()->whereKey($imageId)->first();
        if ($primary === null) {
            return;
        }

        $ordered = $car->images()->orderBy('position')->get();
        $position = 1;
        $primary->update(['position' => $position++]);
        foreach ($ordered as $image) {
            if ($image->id === $primary->id) {
                continue;
            }
            $image->update(['position' => $position++]);
        }
    }

    public static function imageUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (! Storage::disk('public')->exists($path)) {
            return null;
        }

        return asset('storage/'.$path);
    }
}