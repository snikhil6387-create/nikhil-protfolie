<?php $__env->startSection('title', 'Education'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Education</h1>
        <a href="<?php echo e(route('admin.education.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Education
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Degree</th>
                            <th>Institution</th>
                            <th>Field of Study</th>
                            <th>Period</th>
                            <th>Current</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $education; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($edu->degree); ?></td>
                                <td><?php echo e($edu->institution); ?></td>
                                <td><?php echo e($edu->field_of_study ?: '-'); ?></td>
                                <td>
                                    <?php echo e($edu->start_date->format('Y')); ?> - 
                                    <?php echo e($edu->current ? 'Present' : ($edu->end_date ? $edu->end_date->format('Y') : '-')); ?>

                                </td>
                                <td>
                                    <?php if($edu->current): ?>
                                        <span class="badge bg-success">Current</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('admin.education.edit', $edu)); ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="<?php echo e(route('admin.education.destroy', $edu)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No education entries found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php echo e($education->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/Portfolio/resources/views/admin/education/index.blade.php ENDPATH**/ ?>