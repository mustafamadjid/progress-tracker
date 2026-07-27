<?php

namespace App\Features\Roadmap\Livewire;

use App\Features\Roadmap\Services\LearningPathQueryService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class DashboardPage extends Component
{
    public function render(LearningPathQueryService $query): View
    {
        return view('features.roadmap.livewire.dashboard-page', [
            'dashboard' => $query->getPublishedDashboard(),
        ]);
    }
}
