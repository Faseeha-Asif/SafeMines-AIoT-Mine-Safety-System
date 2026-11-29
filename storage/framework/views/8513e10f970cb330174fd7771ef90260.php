<!-- resources/views/gas-monitor.blade.php -->


<?php $__env->startSection('content'); ?>
<?php $__env->startSection('mainClass', ''); ?>


    <!-- HEADER -->
    <div class="mb-4">
        <h3 style="color:#3a1f14;">Gas Monitoring System</h3>
        <p style="color:#8a817c;">Real-time mine gas concentration tracking</p>
    </div>

    <!-- TOP STATS -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-wind"></i>
                </div>
                <h6 >Methane (CH₄)</h6>
          
                <h4 id="ch4-card"><?php echo e($latest->methane ?? 0); ?>ppm</h4>
              
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-cloud"></i>
                </div>
                <h6 >Carbon Monoxide</h6>
                <h4  id="co-card"><?php echo e($latest->carbon_monoxide ?? 0); ?>ppm</h4>
                
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-smog"></i>
                </div>
                <h6 ">Carbon Dioxide</h6>
              <h4  id="co2-card">  <?php echo e($latest->co2 ?? 0); ?> ppm</h4>
               
            </div>
        </div>
        

        <div class="col-md-3">
            <div class="card-box text-center">
                <div class="icon-circle mx-auto mb-2">
                    <i class="fa fa-lungs"></i>
                </div>
                <h6 >H2S</h6>
               <h4  id="h2s-card"><?php echo e($latest->h2s ?? 0); ?>ppm</h4>
               
            </div>
        </div>

    </div>

    <!-- MAIN GRID -->
   
<div class="grid-2">

<!-- GAS TREND CHART -->
<div class="card-box">

    <h5 class="mb-3">Gas Concentration Trends (Live)</h5>

    <div id="gasChart"></div>

    <p class="mt-3 text-muted">
        Real-time monitoring of CO₂, CO, H₂S, and CH₄ levels.
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    var options = {

        series: [
            {
                name: 'CO₂',
                data: <?php echo json_encode($co2, 15, 512) ?>
            },
            {
                name: 'CO',
                data: <?php echo json_encode($co, 15, 512) ?>
            },
            {
                name: 'H₂S',
                data: <?php echo json_encode($h2s, 15, 512) ?>
            },
            {
                name: 'CH₄',
                data: <?php echo json_encode($ch4, 15, 512) ?>
            }
        ],

        chart: {
            type: 'line',
            height: 350,
            toolbar: { show: true }
        },

        stroke: {
            curve: 'smooth',
            width: 3
        },

        markers: {
            size: 4
        },

        xaxis: {
            categories: <?php echo json_encode($labels, 15, 512) ?>
        },

        yaxis: {
            title: {
                text: 'Gas Levels'
            }
        },

        tooltip: {
            shared: true,
            intersect: false
        },

        legend: {
            position: 'top'
        }

    };

   window.sensorChart = new ApexCharts(
    document.querySelector("#gasChart"),
    options
);

window.sensorChart.render();


});
</script>

   
 <!-- AREA STATUS -->


<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.FinalFiles.MainLayoutpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\FYP_PROJECT\FYP_PROJECT\mining-dashboard\resources\views/Admin/FinalFiles/GasMonitorPage.blade.php ENDPATH**/ ?>