
<?php $__env->startSection('mainClass','dashboard-page'); ?>
<?php $__env->startSection('content'); ?>
<!-- TOP BAR -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 style="color:#3a1f14;">Mine Safety Dashboard</h3>
        <p style="color:#8a817c;">
            Real-time monitoring + AI prediction system
        </p>
    </div>

    <div>
        <i class="fa fa-bell fa-lg"></i>
    </div>
</div>

<!-- TOP CARDS -->
<div class="grid-4 mb-4">

    <div class="card-box">
        <div class="icon"><i class="fa fa-wind"></i></div>
     <h5>Current Condition</h5>

<h2 id="dashboard-current-condition" >
<?php echo e($latestPrediction->current_condition ?? 'N/A'); ?>

</h2>


    </div>

    <div class="card-box">
        <div class="icon">
            <i class="fa fa-triangle-exclamation"></i>
        </div>
       <h5>Future Prediction</h5>

<h2 id="dashboard-future-condition">

<?php echo e($latestPrediction->future_prediction ?? 'N/A'); ?>


</h2>
    </div>

    <div class="card-box">
        <div class="icon"><i class="fa fa-microchip"></i></div>
       
        <h5>Device Status</h5>

<h2 id="dashboard-device-status">

<?php echo e($deviceStatus); ?>


</h2>


</div>
<div class="card-box">
        <div class="icon">
            <i class="fa fa-bell fa-lg"></i>
        </div>
        <h5>Total Alerts</h5>

  <h2 id="dashboard-alert-count">
    0
</h2>
  </div>

</div>
<div class="row mb-4">

    <!-- AI RISK -->
    <div class="col-md-6">

        <div class="card-box">

            <h5>Current Risk Level</h5>

            <div id="riskGauge"></div>

        </div>

    </div>

    <!-- ALERT DISTRIBUTION -->
    <div class="col-md-6">

    <div class="card-box">

        <h5>Risk Trend</h5>

        <div id="riskTrendChart"></div>

    </div>

</div>

</div>

<div class="card-box">

  <h5>Complete Sensor Trends</h5>

    <div id="sensorTrendChart"></div>

   

</div>

<!-- MAIN GRID -->
<div class="grid-2">

    <!-- LEFT SIDE -->
    <div>

      

        

    <!-- RIGHT SIDE -->
    <div class="card-box">

    <h5>Mine Safety Status</h5>

     <p>
Current Condition:
<strong  id="dashboard-status-current">
<?php echo e($latestPrediction->current_condition); ?>

</strong>
</p>

<p>
Future Prediction:
<strong  id="dashboard-status-future">
<?php echo e($latestPrediction->future_prediction); ?>

</strong>
</p>

<p>
Anomaly Status:
<strong  id="dashboard-status-anomoly">
<?php echo e($latestPrediction->anomaly_status); ?>

</strong>
</p>

<p>
Risk Score:
<strong  id="dashboard-status-risk">
<?php echo e($latestPrediction->risk_percent); ?>%
</strong>
</p>
    </div>

</div>

<!-- ALERTS -->




<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script>

var options = {

    series: [{
        name: 'Methane',
        data: [0.3, 0.35, 0.4, 0.42, 0.38, 0.45]
    },
    {
        name: 'CO',
        data: [10, 11, 12, 13, 12, 14]
    },
    {
        name: 'CO2',
        data: [500, 520, 610, 600, 620, 630]
    }],

    chart: {
        type: 'line',
        height: 300
    },

    stroke: {
        width: 3
    },

    xaxis: {
        categories: [
            "10:00",
            "10:10",
            "10:20",
            "10:30",
            "10:40",
            "10:50"
        ]
    }

};

var chart = new ApexCharts(
    document.querySelector("#gasChart"),
    options
);

chart.render();
var riskGauge = {

    series: [

        <?php echo e($latestPrediction->risk_percent ?? 0); ?>


    ],

    chart: {

        height: 300,

        type: 'radialBar'
    },

    labels: ['Risk %']

};

window.dashboardRiskGauge =
new ApexCharts(
    document.querySelector("#riskGauge"),
    riskGauge
);

window.dashboardRiskGauge.render();

// risk trend chart
var riskTrendChart = {

    series: [

        {

            name: 'Risk %',

            data: <?php echo json_encode($riskHistory, 15, 512) ?>

        }

    ],

    chart: {

        type: 'line',

        height: 300

    },

    stroke: {

        curve: 'smooth',

        width: 4

    },

    xaxis: {

        categories: <?php echo json_encode($riskLabels, 15, 512) ?>

    },

    yaxis: {

        min: 0,

        max: 100

    }

};

window.dashboardRiskTrendChart =
new ApexCharts(
    document.querySelector("#riskTrendChart"),
    riskTrendChart
);

window.dashboardRiskTrendChart.render();

var gasChart = {

    series: [

        {
            name: 'Methane',
            data: <?php echo json_encode($ch4, 15, 512) ?>
        },

        {
            name: 'CO',
            data: <?php echo json_encode($co, 15, 512) ?>
        },

        {
            name: 'H2S',
            data: <?php echo json_encode($h2s, 15, 512) ?>
        }

    ],

    chart: {

        type: 'line',

        height: 350
    },

    stroke: {

        curve: 'smooth'
    },

    xaxis: {

      categories: <?php echo json_encode($labels, 15, 512) ?>
    }
};

new ApexCharts(

    document.querySelector(
        "#gasTrendChart"
    ),

    gasChart

).render();


var environmentChart = {

    series: [

        {
            name: 'Temperature',
            data: <?php echo json_encode($temperature, 15, 512) ?>
        },

        {
            name: 'Humidity',
            data: <?php echo json_encode($humidity, 15, 512) ?>
        },

        {
            name: 'Pressure',
            data: <?php echo json_encode($pressure, 15, 512) ?>
        }

    ],

    chart: {

        type: 'line',

        height: 350
    },

    stroke: {

        curve: 'smooth'
    },

    xaxis: {

        categories:
            <?php echo json_encode($labels, 15, 512) ?>
    }
};

new ApexCharts(

    document.querySelector(
        "#environmentChart"
    ),

    environmentChart

).render();
var sensorChart = {

    series: [

        {
            name: 'Methane',
            data: <?php echo json_encode($ch4, 15, 512) ?>
        },

        {
            name: 'H2S',
            data: <?php echo json_encode($h2s, 15, 512) ?>
        },

        {
            name: 'CO',
            data: <?php echo json_encode($co, 15, 512) ?>
        },

        {
            name: 'CO2',
            data: <?php echo json_encode($co2, 15, 512) ?>
        },

        {
            name: 'Temperature',
            data: <?php echo json_encode($temperature, 15, 512) ?>
        },

        {
            name: 'Humidity',
            data: <?php echo json_encode($humidity, 15, 512) ?>
        },

        {
            name: 'Pressure',
            data: <?php echo json_encode($pressure, 15, 512) ?>
        }

    ],

    chart: {

        type: 'line',

        height: 450,

        zoom: {
            enabled: true
        }
    },

    stroke: {

        curve: 'smooth',

        width: 2
    },

    legend: {

        position: 'top'
    },

    xaxis: {

        categories: <?php echo json_encode($labels, 15, 512) ?>
    }

};

window.dashboardSensorChart =
new ApexCharts(
    document.querySelector("#sensorTrendChart"),
    sensorChart
);

window.dashboardSensorChart.render();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.FinalFiles.MainLayoutpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\FYP_PROJECT\FYP_PROJECT\mining-dashboard\resources\views/Admin/FinalFiles/MainDashboard.blade.php ENDPATH**/ ?>