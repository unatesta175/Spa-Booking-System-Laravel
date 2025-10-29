<?php
use App\Models\User;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Dashboard
Breadcrumbs::for('dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Dashboard', route('dashboard'));
});
// Service
Breadcrumbs::for('service', function (BreadcrumbTrail $trail) {
    $trail->push('Service', route('service'));
});
Breadcrumbs::for('edit service', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('service');
    $trail->push('Edit Service', route('service.edit', $val));
});
Breadcrumbs::for('create service', function (BreadcrumbTrail $trail) {
    $trail->parent('service');
    $trail->push('Create Service', route('service.create'));
});

// Service Category
Breadcrumbs::for('category', function (BreadcrumbTrail $trail) {
    $trail->push('Category', route('service-category'));
});
Breadcrumbs::for('edit category', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('category');
    $trail->push('Edit Category', route('service-category.edit', $val));
});
Breadcrumbs::for('create category', function (BreadcrumbTrail $trail) {
    $trail->parent('category');
    $trail->push('Create Category', route('service-category.create'));
});

// Service Tag
Breadcrumbs::for('tag', function (BreadcrumbTrail $trail) {
    $trail->push('Tag', route('service-tag'));
});
Breadcrumbs::for('edit tag', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('tag');
    $trail->push('Edit Tag', route('service-tag.edit', $val));
});
Breadcrumbs::for('create tag', function (BreadcrumbTrail $trail) {
    $trail->parent('tag');
    $trail->push('Create Tag', route('service-tag.create'));
});


// Profile
Breadcrumbs::for('profile', function (BreadcrumbTrail $trail) {
    $trail->push('Profile', route('profile'));
});
Breadcrumbs::for('edit profile', function (BreadcrumbTrail $trail) {
    $trail->parent('profile');
    $trail->push('Edit Profile', route('profile.edit'));
});
Breadcrumbs::for('change password', function (BreadcrumbTrail $trail) {
    $trail->parent('profile');
    $trail->push('Change Password', route('password'));
});

// Administrator
Breadcrumbs::for('administrator', function (BreadcrumbTrail $trail) {
    $trail->push('Administrator', route('administrator'));
});
Breadcrumbs::for('register admin', function (BreadcrumbTrail $trail) {
    $trail->parent('administrator');
    $trail->push('Register Admin', route('administrator.register'));
});
Breadcrumbs::for('view admin', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('administrator');
    $trail->push('View Admin', route('administrator.view', $val));
});
Breadcrumbs::for('edit admin', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('administrator');
    $trail->push('Edit Admin', route('administrator.edit', $val));
});

// Affiliate
Breadcrumbs::for('affiliate', function (BreadcrumbTrail $trail) {
    $trail->push('Affiliate', route('affiliate'));
});
Breadcrumbs::for('register affiliate', function (BreadcrumbTrail $trail) {
    $trail->parent('affiliate');
    $trail->push('Register Affiliate', route('affiliate.register'));
});
Breadcrumbs::for('affiliate orders', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('affiliate');
    $trail->push('Affiliate Orders', route('affiliate.view', $val));
});
Breadcrumbs::for('edit affiliate', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('affiliate');
    $trail->push('Edit Affiliate', route('affiliate.edit', $val));
});

// Staff
Breadcrumbs::for('staff', function (BreadcrumbTrail $trail) {
    $trail->push('Staff', route('staff'));
});
Breadcrumbs::for('register staff', function (BreadcrumbTrail $trail) {
    $trail->parent('staff');
    $trail->push('Register Staff', route('staff.register'));
});
Breadcrumbs::for('staff orders', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('staff');
    $trail->push('Staff Orders', route('staff.view', $val));
});
Breadcrumbs::for('edit staff', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('staff');
    $trail->push('Edit Staff', route('staff.edit', $val));
});

// Customer
Breadcrumbs::for('customer', function (BreadcrumbTrail $trail) {
    $trail->push('Customer', route('customer'));
});
Breadcrumbs::for('create customer', function (BreadcrumbTrail $trail) {
    $trail->parent('customer');
    $trail->push('Create Customer', route('customer.create'));
});
Breadcrumbs::for('edit customer', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('customer');
    $trail->push('Edit Customer', route('customer.edit', $val));
});
Breadcrumbs::for('view customer', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('customer');
    $trail->push('View Customer', route('customer.view', $val));
});
Breadcrumbs::for('view orders', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('customer');
    $trail->push('View Order', route('customer.view', $val));
});


// e-Card Order
Breadcrumbs::for('audit logs', function (BreadcrumbTrail $trail) {
    $trail->push('Audit Logs', route('audit'));
});

// e-Card Order
Breadcrumbs::for('e-card orders', function (BreadcrumbTrail $trail) {
    $trail->push('e-Card Orders', route('order'));
});
Breadcrumbs::for('create order', function (BreadcrumbTrail $trail) {
    $trail->parent('e-card orders');
    $trail->push('Create Order', route('order.create'));
});
Breadcrumbs::for('edit order', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('e-card orders');
    $trail->push('Edit Order', route('order.edit', $val));
});
Breadcrumbs::for('guestbook', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('e-card orders');
    $trail->push('Guestbook', route('order.show', $val));
});
Breadcrumbs::for('rsvp', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('e-card orders');
    $trail->push('RSVP', route('order.show', $val));
});

// e-Card Design
Breadcrumbs::for('e-card designs', function (BreadcrumbTrail $trail) {
    $trail->push('e-Card Designs', route('design'));
});
Breadcrumbs::for('add design', function (BreadcrumbTrail $trail) {
    $trail->parent('e-card designs');
    $trail->push('Add Design', route('design.create'));
});
Breadcrumbs::for('edit design', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('e-card designs');
    $trail->push('Edit Design', route('design.edit', $val));
});

// e-Card Frame
Breadcrumbs::for('e-card frames', function (BreadcrumbTrail $trail) {
    $trail->push('e-Card Frames', route('frame'));
});
Breadcrumbs::for('add frame', function (BreadcrumbTrail $trail) {
    $trail->parent('e-card frames');
    $trail->push('Add Frame', route('frame.create'));
});
Breadcrumbs::for('edit frame', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('e-card frames');
    $trail->push('Edit Frame', route('frame.edit', $val));
});

// e-Card Music
Breadcrumbs::for('e-card music', function (BreadcrumbTrail $trail) {
    $trail->push('e-Card Music', route('music'));
});
Breadcrumbs::for('add music', function (BreadcrumbTrail $trail) {
    $trail->parent('e-card music');
    $trail->push('Add Music', route('music.create'));
});
Breadcrumbs::for('edit music', function (BreadcrumbTrail $trail, $val) {
    $trail->parent('e-card music');
    $trail->push('edit Music', route('music.edit', $val));
});

// Settings
Breadcrumbs::for('settings', function (BreadcrumbTrail $trail) {
    $trail->push('Settings', route('settings'));
});

// Appointments
Breadcrumbs::for('appointments', function (BreadcrumbTrail $trail) {
    $trail->push('Appointments', route('admin.appointments'));
});
