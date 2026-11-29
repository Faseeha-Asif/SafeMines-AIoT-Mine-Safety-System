

<?php $__env->startSection('content'); ?>

<!-- HEADER -->
<div class="mb-4">

    <h3 style="color:#3a1f14;">
        Alerts Center
    </h3>

    <p style="color:#8a817c;">
        Real-time AI safety alerts and predictive warnings
    </p>

</div>


<!-- SUMMARY CARDS -->
<div class="row g-3 mb-4">

    <!-- TOTAL ALERTS -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-bell icon-circle mx-auto mb-2"></i>

            <h5>Total Alerts</h5>

            <h3 id="total-alerts">

                <?php echo e($alerts->count()); ?>


            </h3>

        </div>

    </div>

    <!-- WARNINGS -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-triangle-exclamation icon-circle mx-auto mb-2"></i>

            <h5 >Warnings</h5>

            <h3 style="color:#ff9800;"  id="warning-alerts">

                <?php echo e($alerts->where(

                        'severity',

                        'Medium'

                    )->count()); ?>


            </h3>

        </div>

    </div>

    <!-- PREDICTIVE -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-chart-line icon-circle mx-auto mb-2"></i>

            <h5>Predictive Alerts</h5>

            <h3 style="color:#1976d2;" id="predictive-alerts">

                <?php echo e($alerts->where(

                        'alert_type',

                        'Predictive'

                    )->count()); ?>


            </h3>

        </div>

    </div>

    <!-- CRITICAL -->
    <div class="col-md-3">

        <div class="card-box text-center">

            <i class="fa fa-skull-crossbones icon-circle mx-auto mb-2"></i>

            <h5>Critical Alerts</h5>

            <h3 style="color:#d32f2f;" id="critical-alerts" >

                <?php echo e($alerts->where(

                        'severity',

                        'Critical'

                    )->count()); ?>


            </h3>

        </div>

    </div>

</div>

<!-- ALERT FEED -->


    <!-- ALERT FEED -->
<div class="card-box">

    <h5 class="mb-3">
        Live Alert Feed
    </h5>

    <div id="alertsFeed">

<?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<div class="alert-item">

    <div>

        <strong>
            <?php echo e($alert->message); ?>

        </strong>

        <br>

        <small>
            <?php echo e($alert->created_at->format('h:i A')); ?>

            • AI Risk Score:
            <?php echo e($alert->risk_score); ?>%
        </small>

    </div>

    <?php if($alert->severity == 'Critical'): ?>

        <span class="badge-danger">
            Critical
        </span>

    <?php elseif($alert->severity == 'High'): ?>

        <span class="badge-danger">
            Predictive
        </span>

    <?php else: ?>

        <span class="badge-warning">
            Anomaly
        </span>

    <?php endif; ?>

</div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>

</div>

</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<script>

async function updateAlerts()
{
    try
    {
        console.log("Fetching alerts...");
        const response =
            await fetch('/api/live-alerts');

        const alerts =
            await response.json();
        console.log(alerts);
        let html = '';

        alerts.forEach(alert => {

            let badge = '';

            if(alert.severity === 'Critical')
            {
                badge =
                '<span class="badge-danger">Critical</span>';
            }
            else if(alert.severity === 'High')
            {
                badge =
                '<span class="badge-danger">Predictive</span>';
            }
            else
            {
                badge =
                '<span class="badge-warning">Anomaly</span>';
            }

            html += `

            <div class="alert-item">

                <div>

                    <strong>
                        ${alert.message}
                    </strong>

                    <br>

                    <small>

                        ${alert.created_at}

                        • AI Risk Score:

                        ${alert.risk_score}%

                    </small>

                </div>

                ${badge}

            </div>

            `;
        });

        document.getElementById(
            'alertsFeed'
        ).innerHTML = html;

        // ======================
        // Update counters
        // ======================

        const total =
            alerts.length;

        const critical =
            alerts.filter(
                a => a.severity === 'Critical'
            ).length;

        const predictive =
            alerts.filter(
                a => a.alert_type === 'Predictive'
            ).length;

        const warning =
            alerts.filter(
                a => a.severity === 'Medium'
            ).length;

        document.getElementById(
            'total-alerts'
        ).innerText = total;

        document.getElementById(
            'critical-alerts'
        ).innerText = critical;

        document.getElementById(
            'predictive-alerts'
        ).innerText = predictive;

        document.getElementById(
            'warning-alerts'
        ).innerText = warning;
    }
    catch(error)
    {
        console.error(error);
    }
}

setInterval(
    updateAlerts,
    3000
);

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.FinalFiles.MainLayoutpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FYP_PROJECT\mining-dashboard\resources\views/Admin/FinalFiles/AlertsPage.blade.php ENDPATH**/ ?>