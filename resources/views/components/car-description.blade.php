@props(['carDescription'=>''])
<div class="theme-card p-4 space-y-4">
    <h2 class="text-xl md:text-2xl font-semibold mt-4 text-content-primary">Detailed Description</h2>
    <p class="details overflow-hidden text-content-secondary leading-relaxed"></p>
    <button
        type="button"
        class="bg-accent hover:bg-accent-hover flex items-center text-surface-primary font-bold py-2 px-4 rounded-full duration-500 transition-colors"
        id="show-more-details" onclick="toggleDetails()">
        See More Details
    </button>
</div>
<script>
    let content = @json($carDescription);
    let toggleDesc = false;
    const details = document.querySelector('.details');
    details.innerHTML=content.substring(0,800);

    function toggleDetails() {
        const button = document.getElementById('show-more-details');
        toggleDesc =!toggleDesc;
        if (toggleDesc===true) {
            details.innerHTML = content;
            button.innerHTML = 'See Less Details ';
        } else {
            details.innerHTML=content.substring(0,800);
            button.innerHTML = 'See More Details';
        }
    }
</script>