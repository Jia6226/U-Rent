// chart.js - extracted from eco-impact.php
(function(){
    try{
        var labels = (window.ecoChartData && window.ecoChartData.labels) || [];
        var data = (window.ecoChartData && window.ecoChartData.data) || [];
        var ctx = document.getElementById('co2Chart');
        var co2Chart = null;
        if(ctx && labels.length){
            co2Chart = new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'CO₂ saved (kg)',
                        data: data,
                        backgroundColor: '#024d12ff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    }catch(err){ console.error(err); }

    // Toggle function for View More / View Less
    try{
        var catList = document.getElementById('cat-list');
        var btn = document.getElementById('view-more-btn');
        if(!catList || !btn) return;
        var count = catList.querySelectorAll('.cat-card').length;
        if(count <= 3){ btn.style.display='none'; return; }
        catList.classList.add('collapsed');
        btn.textContent = 'View More';
        btn.addEventListener('click', function(e){
            e.preventDefault();
            if(catList.classList.contains('collapsed')){
                catList.classList.remove('collapsed');
                btn.textContent = 'View Less';
            } else {
                catList.classList.add('collapsed');
                btn.textContent = 'View More';
                catList.scrollIntoView({behavior:'smooth',block:'start'});
            }
            try{ if(typeof co2Chart !== 'undefined' && co2Chart && co2Chart.resize) co2Chart.resize(); }catch(e){}
        });
    }catch(e){ /* silent */ }
})();
