<?php

namespace App\Support;

class AdminModules
{
    public const MODULES = [
        'user' => ['Admin Users', 'admin.user.index', 'bx-user'],
        'instructor' => ['Instructors', 'admin.instructor.index', 'bx-chalkboard'],
        'category' => ['Categories', 'admin.category.index', 'bx-category'],
        'sub_category' => ['Sub Categories', 'admin.sub-category.index', 'bx-list-ul'],
        'banner' => ['Banners', 'admin.banner.index', 'bx-image-alt'],
        'blog' => ['Blogs', 'admin.blog.index', 'bx-news'],
        'course' => ['Courses', 'admin.courses.index', 'bx-book-open'],
        'role' => ['Roles & Permissions', 'admin.role.index', 'bx-shield-quarter'],
        'info' => ['Info Cards', 'admin.info.index', 'bx-info-circle'],
        'testimonial' => ['Testimonials', 'admin.testimonial.index', 'bx-comment-detail'],
        'contact' => ['Contact Inquiries', 'admin.contact.index', 'bx-envelope'],
        'setting' => ['Settings', 'admin.setting.index', 'bx-cog'],
    ];
}
