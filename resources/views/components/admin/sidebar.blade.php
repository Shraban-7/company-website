<?php
$setting = settings();
$route = request()->route()->getName();
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/" class="brand-link">
        <img src="{{ storage_url($setting->company_logo) }}" alt="Logo" class="brand-image">
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <x-admin.nav-item route="admin.dashboard">
                    <i class="fa fa-house nav-icon"></i> Dashboard
                </x-admin.nav-item>

                <li class="nav-item {{ request()->routeIs('project-requests.*') ? 'menu-open': '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-table"></i>
                        <p>
                            Project Request
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="project-requests.settings">
                            <x-admin.nav-link-text>Settings</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="project-requests.index">
                            <x-admin.nav-link-text>All Request</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>

                <li class="nav-item {{ request()->routeIs('products.*') ? 'menu-open': '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-basket-shopping"></i>
                        <p>
                            Product
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="products.categories.main">
                            <x-admin.nav-link-text>Category</x-admin.nav-link-text>
                        </x-admin.nav-item>
                        <x-admin.nav-item route="products.main">
                            <x-admin.nav-link-text>Products</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-table"></i>
                        <p>
                            Common
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <x-admin.nav-item route="technology.index">
                            <x-admin.nav-link-text>Technology</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="dev-cycle.index">
                            <x-admin.nav-link-text>Development Cycle</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="partner.index">
                            <x-admin.nav-link-text>Partner</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="journey.index">
                            <x-admin.nav-link-text>Journey</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="review.index">
                            <x-admin.nav-link-text>Review</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>

                <li class="nav-item {{ request()->routeIs('admin.blogs.*') ? 'menu-open': '' }} ">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-blog"></i>
                        <p>Blog<i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="admin.blogs.categories.index">
                            <x-admin.nav-link-text>Category</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="admin.blogs.index">
                            <x-admin.nav-link-text>Post</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>


                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-c"></i>
                        <p>
                            Career
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="jobs.information.index">
                            <x-admin.nav-link-text>Jobs</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="jobs.application.index">
                            <x-admin.nav-link-text>Applications</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-user-graduate"></i>
                        <p>
                            Course
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="admin.course-registration">
                            <x-admin.nav-link-text>Registered Aplicant</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="registration-transaction.index">
                            <x-admin.nav-link-text>Payment Status</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="course.index">
                            <x-admin.nav-link-text>Courses</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="course-category.index">
                            <x-admin.nav-link-text>Category</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="course-type.index">
                            <x-admin.nav-link-text>Type</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="course-venue.index">
                            <x-admin.nav-link-text>Venue</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="course-instructor.index">
                            <x-admin.nav-link-text>Instrucor</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>

                <li class="nav-item {{ request()->routeIs('services.*') ? 'menu-open': '' }} ">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-s"></i>
                        <p>Service <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">

                        <x-admin.nav-item route="services.main">
                            <x-admin.nav-link-text>Services</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="services.informations.index">
                            <x-admin.nav-link-text>Informations</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="services.sub-services.index">
                            <x-admin.nav-link-text>Sub Service</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="services.budget.index">
                            <x-admin.nav-link-text>Budget</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="services.industry.index">
                            <x-admin.nav-link-text>Industries</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>
                <!-- End Service Routes -->


                @role('Admin')
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-table"></i>
                        <p>
                            Roles
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="roles.index">
                            <x-admin.nav-link-text>All Roles</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="roles.create">
                            <x-admin.nav-link-text>Create Role</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>
                @endrole
                @role('Admin')
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>
                            Users
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <x-admin.nav-item route="user.index">
                            <x-admin.nav-link-text>All User</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="user.create">
                            <x-admin.nav-link-text>Create User</x-admin.nav-link-text>
                        </x-admin.nav-item>

                    </ul>
                </li>
                @endrole


                <!-- Home Routes -->
                <li class="nav-item {{ request()->routeIs('about.*') ? 'menu-open': '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-house"></i>
                        <p>About<i class="fas fa-angle-left right"></i></p>
                    </a>

                    <ul class="nav nav-treeview">

                        <x-admin.nav-item route="about.clients.index">
                            <x-admin.nav-link-text>Clients</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="teams.index">
                            <x-admin.nav-link-text>Team</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>

                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="aboutourEvent.index">
                            <x-admin.nav-link-text>Event</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>

                    <ul class="nav nav-treeview">
                        <x-admin.nav-item route="ourDevelopmentProcess.index">
                            <x-admin.nav-link-text>DevProcess</x-admin.nav-link-text>
                        </x-admin.nav-item>
                    </ul>
                </li>

                <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'menu-open': '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>Settings <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">

                        <x-admin.nav-item route="admin.settings.address">
                            <x-admin.nav-link-text>Address</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="admin.settings.faq.index">
                            <x-admin.nav-link-text>FAQ</x-admin.nav-link-text>
                        </x-admin.nav-item>

                        <x-admin.nav-item route="admin.settings.website">
                            <x-admin.nav-link-text>Website</x-admin.nav-link-text>
                        </x-admin.nav-item>

                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>