<?php $__env->startSection('content'); ?>
    <h3>
        Contact
    </h3>
    <p>
        Name: <?php echo e($contact['name']); ?>

    </p>
    <p>
        Adress: <?php echo e($contact['adress']); ?>

    </p>
    <p>
        Phone: <?php echo e($contact['phone']); ?>

    </p>
    <p>
        Email: <?php echo e($contact['email']); ?>

    </p>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /project_name/resources/views/main/contact.blade.php ENDPATH**/ ?>