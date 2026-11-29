



<?php $__env->startSection('mainClass', 'ai-page'); ?>

<div class="main ai-page">

    <!-- ================= TOP SUMMARY CARDS ================= -->
    <div class="grid-3 mb-4">

        <div class="card-box text-center">
            <h5>Current Condition</h5>

            <h2 style="color:#ff9800;" id="current-condition-card" >

                <?php echo e($prediction['current_condition'] ?? 'N/A'); ?>


            </h2>

        </div>

        <div class="card-box text-center">
            <h5>Anomaly Status</h5>

            <h2 id="anomaly-status-card" >

                <?php echo e($prediction['anomaly_status'] ?? 'N/A'); ?>


            </h2>

           
        </div>

        <div class="card-box text-center">
            <h5>Future Prediction</h5>

            <h2 id="future-prediction-card">

                <?php echo e($prediction['future_prediction'] ?? 'N/A'); ?>


            </h2>

        </div>

    </div>


    <!-- ================= MAIN VISUAL DASHBOARD ================= -->
    <div class="grid-2 mb-4">

        <!-- RISK GAUGE -->
        <div class="card-box text-center">

            <h4>AI Risk Level</h4>

            <div id="aiRiskGauge"></div>

            <small class="text-muted">
                Overall system anomaly score
            </small>

        </div>

        <!-- RISK TREND -->
        <div class="card-box">

            <h4>Risk Trend</h4>

            <div id="riskTrendChart"></div>

        </div>

    </div>


    <!-- ================= GAS IMPACT + ACTION ================= -->
  

        



<?php $__env->startSection('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>

    // =========================================================
    // GET ANOMALY SCORE FROM LARAVEL
    // =========================================================

    let anomalyScore =

        <?php echo e($prediction['anomaly_score'] ?? -0.70); ?>;

    // ---------------------------------------------------------
    // CONVERT SCORE TO PERCENT
    // ---------------------------------------------------------

    let riskPercent = Math.abs(
        anomalyScore * 100
    );

    // =========================================================
    // RISK GAUGE
    // =========================================================
var gauge = {

    series: [<?php echo e($riskPercent); ?>],

    chart: {

        type: 'radialBar',

        height: 280
    },

    labels: ['Risk %']
};

window.riskGauge = new ApexCharts(
    document.querySelector("#aiRiskGauge"),
    gauge
);

riskGauge.render();
    // =========================================================
// RISK TREND
// =========================================================

var trend = {

    series: [{
        name: 'Risk %',
        data: <?php echo json_encode($riskHistory, 15, 512) ?>
    }],

    chart: {
        type: 'line',
        height: 280
    },

    stroke: {
        curve: 'smooth'
    },

    markers: {
        size: 4
    },

    xaxis: {
        categories: <?php echo json_encode($riskLabels, 15, 512) ?>
    },

    yaxis: {
        min: 0,
        max: 100,
        title: {
            text: 'Risk %'
        }
    }

};

window.riskTrendChart = new ApexCharts(
    document.querySelector("#riskTrendChart"),
    trend
);

riskTrendChart.render();
    // =========================================================
    // GAS IMPACT ANALYSIS
    // =========================================================

    var contributors = {

    series: [{
        data: <?php echo json_encode($contributors, 15, 512) ?>
    }],

    chart: {
        type: 'bar',
        height: 280
    },

    plotOptions: {
        bar: {
            horizontal: true
        }
    },

    dataLabels: {
        enabled: true
    },

    xaxis: {
        categories: [
            'Methane',
            'Carbon Monoxide',
            'H₂S',
            'Temperature'
        ]
    }

};

new ApexCharts(
    document.querySelector("#contributorsChart"),
    contributors
).render();

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.FinalFiles.MainLayoutpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FYP_PROJECT\mining-dashboard\resources\views/Admin/FinalFiles/AIpredictionPage.blade.php ENDPATH**/ ?>