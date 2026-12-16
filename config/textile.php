<?php

return [
    'demo' => env('DEMO_MODE', false),
    'password' => env('SEED_PASSWORD'),
    'roles' => [
        'Super Admin' => ['settings', 'audit', 'manage'],
        'Factory Manager' => ['reports.view', 'workflows.approve'],
        'QA Manager' => ['master.standards', 'quality.decide', 'vision.review'],
        'QC Inspector' => ['quality.inspect', 'vision.detect'],
        'Production Supervisor' => ['production.edit'],
        'Maintenance Technician' => ['maintenance.edit'],
        'Demo Viewer' => ['reports.view', 'quality.view', 'production.view'],
    ]];
