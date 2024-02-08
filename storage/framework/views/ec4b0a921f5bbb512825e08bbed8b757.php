<?php use App\Http\Resources\AuthUserResources; ?>

<?php echo app('Illuminate\Foundation\Vite')(['resources/assets/scss/app.scss', 'resources/assets/js/app/app.js']); ?>

<?php $__env->startSection('content'); ?>
    <div id="app"></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        window.user = <?php echo json_encode(AuthUserResources::make(Auth::user()), JSON_THROW_ON_ERROR, 512) ?>;
        window.projectConfig = <?php echo json_encode(config('project'), JSON_THROW_ON_ERROR, 512) ?>;
    </script>

    <?php if(config('project.metric.google.enabled')): ?>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e(config('project.metric.yandex.id')); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());

            gtag('config', <?php echo e(config('project.metric.yandex.id')); ?>);
        </script>
        <!-- /Google tag (gtag.js) -->
    <?php endif; ?>

    <?php if(config('project.metric.yandex.enabled')): ?>
        <!-- Yandex.Metrika counter -->
        <script type="text/javascript">
            (function (m, e, t, r, i, k, a) {
                m[i] = m[i] || function () {
                    (m[i].a = m[i].a || []).push(arguments)
                };
                m[i].l = 1 * new Date();
                for (var j = 0; j < document.scripts.length; j++) {
                    if (document.scripts[j].src === r) {
                        return;
                    }
                }
                k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
            })
            (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

            ym(<?php echo e(config('project.metric.yandex.id')); ?>, "init", {
                clickmap: <?php echo e(config('project.metric.yandex.clickmap')); ?>,
                trackLinks: <?php echo e(config('project.metric.yandex.trackLinks')); ?>,
                accurateTrackBounce: <?php echo e(config('project.metric.yandex.accurateTrackBounce')); ?>,
                webvisor: <?php echo e(config('project.metric.yandex.webvisor')); ?>

            });
        </script>
        <noscript>
            <div><img src="https://mc.yandex.ru/watch/<?php echo e(config('project.metric.yandex.id')); ?>"
                      style="position:absolute; left:-9999px;" alt=""/></div>
        </noscript>
        <!-- /Yandex.Metrika counter -->
    <?php endif; ?>

<?php $__env->stopPush(); ?>




<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/app/index.blade.php ENDPATH**/ ?>