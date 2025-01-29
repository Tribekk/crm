<?php use App\Http\Resources\AuthUserResources; ?>

<?php echo app('Illuminate\Foundation\Vite')(['resources/assets/scss/app.scss', 'resources/assets/js/app/app.js']); ?>

<?php $__env->startSection('content'); ?>
    <div id="app"></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        window.user = <?php echo json_encode(AuthUserResources::make(Auth::user()), JSON_THROW_ON_ERROR, 512) ?>;
    </script>
<?php $__env->stopPush(); ?>




<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/app/index.blade.php ENDPATH**/ ?>