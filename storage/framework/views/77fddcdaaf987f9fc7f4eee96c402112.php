<!-- Navigation Bar -->
<nav class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-2 hover:opacity-90 transition">
                    <i class="fas fa-graduation-cap text-2xl"></i>
                    <span class="text-2xl font-bold">QuizMaster</span>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-6 text-white">

    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('dashboard')); ?>" class="hover:opacity-80">Dashboard</a>

        <?php if(auth()->user()->role === 'teacher'): ?>
            <a href="<?php echo e(route('quizzes.index')); ?>">My Quizzes</a>
            <a href="<?php echo e(route('quizzes.create')); ?>">Create</a>
        <?php else: ?>
            <a href="<?php echo e(route('quizzes.available')); ?>">Quizzes</a>
            <a href="<?php echo e(route('scores.my-scores')); ?>">Scores</a>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button>Logout</button>
        </form>
    <?php endif; ?>

    <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('login')); ?>">Login</a>
        <a href="<?php echo e(route('register')); ?>">Register</a>
    <?php endif; ?>

</div>

            <!-- Desktop Menu -->
           

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md hover:bg-blue-700 focus:outline-none transition" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden pb-4" id="mobile-menu">
            <?php if(Route::has('login')): ?>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>

                    <?php if(auth()->user()->isTeacher()): ?>
                        <a href="<?php echo e(route('quizzes.index')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                            <i class="fas fa-book mr-2"></i>My Quizzes
                        </a>
                        <a href="<?php echo e(route('quizzes.create')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                            <i class="fas fa-plus-circle mr-2"></i>Create Quiz
                        </a>
                    <?php elseif(auth()->user()->isStudent()): ?>
                        <a href="<?php echo e(route('quizzes.available')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                            <i class="fas fa-list mr-2"></i>Available Quizzes
                        </a>
                        <a href="<?php echo e(route('scores.my-scores')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                            <i class="fas fa-star mr-2"></i>My Scores
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('profile.edit')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-user mr-2"></i>My Profile
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <?php if(Route::has('register')): ?>
                        <a href="<?php echo e(route('register')); ?>" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition">
                            <i class="fas fa-user-plus mr-2"></i>Register
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
<?php /**PATH C:\Users\User\Herd\online_quiz_system\resources\views/components/navbar.blade.php ENDPATH**/ ?>