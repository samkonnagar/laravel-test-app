<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index', ["company_name" => "Acme Corp"]);
});

Route::get('/pricing', function () {
    $pricingPlans = [
        ['id' => 1, 'name' => 'Basic', 'description' => 'For new makers who want to fine-tune and test an idea.', 'price' => "0$"],
        ['id' => 2, 'name' => 'Pro', 'description' => 'For creators with multiple ideas to efficiently test and refine them.', 'price' => "10$"],
        ['id' => 3, 'name' => 'Enterprise', 'description' => 'For productive shippers who want to work more efficiently.', 'price' => "20$"],
    ];
    return view('pricing.index', ['pricingPlans' => $pricingPlans]);
});

Route::get('/plan/{id}', function ($id) {
    $pricingPlans = [
        ['id' => 1, 'name' => 'Basic', 'description' => 'For new makers who want to fine-tune and test an idea.', 'price' => "0$", 'features' => ['1 landing page included', '1,000 visits/mo', 'Access to all UI blocks', '50 conversion actions included', 'Real-time analytics']],
        ['id' => 2, 'name' => 'Pro', 'description' => 'For creators with multiple ideas to efficiently test and refine them.', 'price' => "10$", 'features' => ['All Free features', '5 landing pages included', '50,000 visits/mo', '1,000 conversion actions included', 'Real-time analytics', '1% payment commission']],
        ['id' => 3, 'name' => 'Enterprise', 'description' => 'For productive shippers who want to work more efficiently.', 'price' => "20$", 'features' => ['All Standard features', '20 landing pages included', '200,000 visits/mo', '5,000 conversion actions included', 'Real-time analytics', 'No payment commission', 'Priority support']],
    ];
    return view('plan.index', ['plan' => $pricingPlans[$id - 1]]);
});
