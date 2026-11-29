<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SafeMines Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* ================= ROOT ================= */
:root{
    --mine-dark:#2b1d17;
    --mine-brown:#4a2e24;
    --mine-rust:#7a4b32;
    --safety-gold:#c58b2b;
    --soft-beige:#f6f2ed;
    --text-dark:#2d241f;
    --card:#ffffff;
    --border:#ddd4ca;
}

/* ================= BODY ================= */
body{
    font-family:'Poppins',sans-serif;
    background:var(--soft-beige);
    margin:0;
    color:var(--text-dark);
}

/* ================= SIDEBAR (FIXED PROPERLY) ================= */
.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;

    background: linear-gradient(
        180deg,
        #f0c36a,
        #c58b2b,
        #a8741f
    );

    padding:0 15px;
    display:flex;
    flex-direction:column;
}

/* ================= LOGO ================= */
.logo-box{
    display:flex;
    justify-content:center;
    padding:0%;
}
.logo-box img{
    width:200px;
    height:200px;
}

/* ================= MENU ================= */
.menu a{
    display:flex;
    gap:10px;
    padding:12px;
    margin:6px 0;
    text-decoration:none;
    color:var(--text-dark);
    border-radius:8px;
    transition:0.2s;
}
.menu a:hover{
    background:rgba(0,0,0,0.1);
}
.menu a.active{
    background:#3a2a22;
    color:white;
}

/* ================= MAIN WRAPPER ================= */
.main{
    margin-left:260px;
    padding:30px;
    position:relative;
    z-index:1;
    overflow-x:hidden;
}

/* ================= PAGE SPECIFIC ================= */
.main.ai-page{
    padding:15px;
}

/* ================= CARDS ================= */
.card-box{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:10px;
    padding:20px;
    box-sizing:border-box;
    width:100%;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

/* ================= GRIDS ================= */
.grid-2{
    display:grid;
    grid-template-columns:1fr;
    gap:20px;
}

.grid-3{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}
.grid-4{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}
@media(max-width:992px){
    .grid-4{
        grid-template-columns:1fr;
    }
}
/* ================= RESPONSIVE ================= */
@media(max-width:992px){
    .sidebar{
        width:220px;
    }
    .main{
        margin-left:220px;
    }
    .grid-2,
    .grid-3{
        grid-template-columns:1fr;
    }
}

</style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">

    <div class="logo-box">
        <img src="<?php echo e(asset('SafeMines_Logo-01-removebg-preview.png')); ?>">
    </div>

    <div class="menu">

    <a href="<?php echo e(url('/')); ?>" class="<?php echo e(request()->is('/') ? 'active' : ''); ?>">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="<?php echo e(url('/gas-monitor')); ?>" class="<?php echo e(request()->is('gas-monitor') ? 'active' : ''); ?>">
        <i class="fa fa-wave-square"></i> Real-time Monitor
    </a>

    <a href="<?php echo e(url('/AI-Prediction')); ?>" class="<?php echo e(request()->is('AI-Prediction') ? 'active' : ''); ?>">
        <i class="fa fa-lightbulb"></i> Predictive Insights
    </a>

    <a href="<?php echo e(url('/Alerts')); ?>" class="<?php echo e(request()->is('Alerts') ? 'active' : ''); ?>">
        <i class="fa fa-bell"></i> Alerts
    </a>

    

    <!-- ✔ ADDED BACK -->
    <a href="<?php echo e(url('/Devices')); ?>" class="<?php echo e(request()->is('Devices') ? 'active' : ''); ?>">
        <i class="fa fa-microchip"></i> Devices
    </a>

</div>

</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="main <?php echo $__env->yieldContent('mainClass'); ?>">
    <?php echo $__env->yieldContent('content'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<?php echo $__env->yieldContent('scripts'); ?>
<script src="<?php echo e(asset('assets/js/realtime.js')); ?>"></script>
</body>
</html><?php /**PATH C:\Users\HP\Downloads\FYP_PROJECT\FYP_PROJECT\mining-dashboard\resources\views/Admin/FinalFiles/MainLayoutpage.blade.php ENDPATH**/ ?>