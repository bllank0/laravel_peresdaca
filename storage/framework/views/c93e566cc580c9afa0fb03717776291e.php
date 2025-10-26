<?php $__env->startSection('content'); ?>
    <img src="<?php echo e(URL::asset('images/' . $image)); ?>" alt="">
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /project_name/resources/views/main/galery.blade.php ENDPATH**/ ?>