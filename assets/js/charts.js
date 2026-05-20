// Example: simple chart using Chart.js
document.addEventListener("DOMContentLoaded", function(){
    let ctx = document.getElementById('myChart');
    if(ctx){
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr'],
                datasets: [{
                    label: 'Monthly Income',
                    data: [5000,7000,6000,8000],
                    backgroundColor: 'rgba(110,142,251,0.7)'
                }]
            }
        });
    }
});
