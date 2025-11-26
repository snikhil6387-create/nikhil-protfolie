<?php $__env->startSection('title', 'Experiences'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Experiences</h1>
        <a href="<?php echo e(route('admin.experiences.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Experience
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Period</th>
                            <th>Current</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $experiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $experience): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($experience->title); ?></td>
                                <td><?php echo e($experience->company); ?></td>
                                <td><?php echo e($experience->location ?: '-'); ?></td>
                                <td>
                                    <?php echo e($experience->start_date->format('M Y')); ?> - 
                                    <?php echo e($experience->current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '-')); ?>

                                </td>
                                <td>
                                    <?php if($experience->current): ?>
                                        <span class="badge bg-success">Current</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('admin.experiences.edit', $experience)); ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="<?php echo e(route('admin.experiences.destroy', $experience)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No experiences found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php echo e($experiences->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/Portfolio/resources/views/admin/experiences/index.blade.php ENDPATH**/ ?>