<?php $__env->startSection('title','App | Login'); ?>
<?php echo app('Illuminate\Foundation\Vite')(['resources/assets/scss/app.scss', 'resources/assets/js/auth/app.js']); ?>

<?php $__env->startSection('content'); ?>
    <div id="app"></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/auth/login.blade.php ENDPATH**/ ?>