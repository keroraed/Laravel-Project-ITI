<?php

namespace App\Http\Controllers\Api\V1\Employer;

use App\Domain\Application\Models\Application;
use App\Domain\Application\Services\ApplicationService;
use App\Domain\Job\Models\Job;
use App\Domain\Payment\Services\PaymentService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Application\ApplicationResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    use ApiResponse;

    public function forJob(Job $job, ApplicationService $applications): JsonResponse
    {
        $this->authorize('viewApplications', $job);

        return $this->success(ApplicationResource::collection($applications->jobApplications($job->id)), 'Applicants retrieved.');
    }

    public function update(Request $request, Application $application, ApplicationService $applications): JsonResponse
    {
        $this->authorize('updateStatus', $application);
        $data = $request->validate([
            'status' => ['required', Rule::in(['reviewed', 'accepted', 'rejected'])],
            'employer_notes' => ['nullable', 'string'],
        ]);

        return $this->success(ApplicationResource::make($applications->updateStatus($application, $data['status'], $data['employer_notes'] ?? null)), 'Application updated.');
    }

    public function pay(Request $request, Application $application, PaymentService $payments): JsonResponse
    {
        $this->authorize('pay', $application);
        $data = $request->validate([
            'gateway' => ['nullable', Rule::in(['stripe', 'paypal'])],
            'amount' => ['nullable', 'integer', 'min:1'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        return $this->success($payments->initiate($application, $data['gateway'] ?? 'stripe', $data['amount'] ?? 9900, $data['currency'] ?? 'USD'), 'Payment initiated.', 202);
    }
}
