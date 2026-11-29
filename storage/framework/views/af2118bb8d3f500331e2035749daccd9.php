<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php if(auth()->guard()->check()): ?>
    <p>Congrats</p>
    <form action="/logout" method="POST">
        <?php echo csrf_field(); ?>

        <button> Log Out </button>
    </form>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
    <h2>Create a Post</h2>
    <form action="/create-post" method="POST">
        <?php echo csrf_field(); ?>
        <input type="text" name="title" placeholder="Title">
        <textarea name="body" placeholder="Body"></textarea>
        <button>Save Post</button>
    </form>
    </div>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
    <h2>All Posts</h2>
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="background-color: gray;">
            <h3><?php echo e($post['title']); ?> by <?php echo e($post->user->name); ?></h3>
            <?php echo e($post['body']); ?>

            <p><a href="/edit-post/<?php echo e($post->id); ?>">Edit</a></p>
            <form action="/delete-post/<?php echo e($post->id); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button>Delete</button>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
    <?php else: ?>
    <h1>Welcome to the Home Page</h1>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
        <h2>Register</h2>
        <form action="/register" method="POST">
            <?php echo csrf_field(); ?>
            <input type="text" name="name" placeholder="Name">
            <input type="text" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button>Register</button>
        </form>
    </div>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
        <h2>Login </h2>
        <form action="/login" method="POST">
            <?php echo csrf_field(); ?>
            <input type="text" name="loginname" placeholder="Name">
            <input type="password" name="loginpassword" placeholder="Password">
            <button>Log In</button>
        </form>
    </div>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\Users\aguir\crud-app\resources\views/home.blade.php ENDPATH**/ ?>