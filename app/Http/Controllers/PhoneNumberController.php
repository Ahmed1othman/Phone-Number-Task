<?php

namespace App\Http\Controllers;

use App\Services\PhoneNumberService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

/**
 * PhoneNumberController
 * 
 * Handles the display and filtering of phone numbers with server-side pagination
 * Uses service layer for business logic separation
 */
class PhoneNumberController extends Controller
{
    /**
     * @var PhoneNumberService
     */
    private PhoneNumberService $phoneNumberService;

    /**
     * Constructor
     *
     * @param PhoneNumberService $phoneNumberService
     */
    public function __construct(PhoneNumberService $phoneNumberService)
    {
        $this->phoneNumberService = $phoneNumberService;
    }

    /**
     * Display the main phone numbers listing page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $request->validate([
            'country' => 'nullable|string',
            'state' => 'nullable|in:valid,invalid,all',
            'search' => 'nullable|string',
        ]);

        // Get filters from request
        $filters = $request->only(['country', 'state', 'search']);

        // Get paginated phone numbers through service
        $phoneNumbers = $this->phoneNumberService->getPaginatedPhoneNumbers($filters, 15);

        // Get filter options through service
        $filterOptions = $this->phoneNumberService->getFilterOptions();

        // Get statistics through service
        $statistics = $this->phoneNumberService->getStatistics();

        return view('phone-numbers.index', [
            'phoneNumbers' => $phoneNumbers,
            'countries' => $filterOptions['countries'],
            'states' => $filterOptions['states'],
            'statistics' => $statistics,
        ]);
    }

    /**
     * Get phone numbers data as JSON (for AJAX requests)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getData(Request $request): JsonResponse
    {
        $request->validate([
            'country' => 'nullable|string',
            'state' => 'nullable|in:valid,invalid,all',
            'search' => 'nullable|string',
        ]);

        // Get filters from request
        $filters = $request->only(['country', 'state', 'search']);

        // Get paginated phone numbers through service
        $phoneNumbers = $this->phoneNumberService->getPaginatedPhoneNumbers($filters, 15);

        return response()->json([
            'data' => $phoneNumbers->items(),
            'pagination' => [
                'current_page' => $phoneNumbers->currentPage(),
                'last_page' => $phoneNumbers->lastPage(),
                'per_page' => $phoneNumbers->perPage(),
                'total' => $phoneNumbers->total(),
                'from' => $phoneNumbers->firstItem(),
                'to' => $phoneNumbers->lastItem(),
            ],
            'links' => [
                'first' => $phoneNumbers->url(1),
                'last' => $phoneNumbers->url($phoneNumbers->lastPage()),
                'prev' => $phoneNumbers->previousPageUrl(),
                'next' => $phoneNumbers->nextPageUrl(),
            ]
        ]);
    }

    /**
     * Get statistics data as JSON
     *
     * @return JsonResponse
     */
    public function getStatistics(): JsonResponse
    {
        $statistics = $this->phoneNumberService->getStatistics();
        return response()->json($statistics);
    }

    /**
     * Get available filter options
     *
     * @return JsonResponse
     */
    public function getFilterOptions(): JsonResponse
    {
        $filterOptions = $this->phoneNumberService->getFilterOptions();
        return response()->json($filterOptions);
    }

    /**
     * Bulk validate phone numbers from the sample database
     * This method can be used to process existing data
     *
     * @return JsonResponse
     */
    public function bulkValidate(): JsonResponse
    {
        $result = $this->phoneNumberService->bulkValidatePhoneNumbers();

        $message = $result['success'] 
            ? "Successfully processed {$result['processed']} out of {$result['total']} phone numbers"
            : "Processed {$result['processed']} out of {$result['total']} phone numbers with some errors";

        return response()->json([
            'message' => $message,
            'processed' => $result['processed'],
            'total' => $result['total'],
            'errors' => $result['errors'],
            'success' => $result['success']
        ]);
    }

    /**
     * Import phone numbers from request data
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function import(Request $request): JsonResponse
    {
        $phoneNumbers = $request->input('phone_numbers', []);
        
        if (empty($phoneNumbers)) {
            return response()->json([
                'message' => 'No phone numbers provided for import',
                'note' => 'Use php artisan db:seed --class=PhoneNumberSeeder to populate sample data'
            ], 400);
        }

        $result = $this->phoneNumberService->importPhoneNumbers($phoneNumbers);

        $message = $result['success']
            ? "Successfully imported {$result['imported']} phone numbers"
            : "Imported {$result['imported']} phone numbers with some issues";

        return response()->json([
            'message' => $message,
            'imported' => $result['imported'],
            'duplicates' => $result['duplicates'],
            'total_processed' => $result['total_processed'],
            'errors' => $result['errors'],
            'success' => $result['success']
        ]);
    }

    /**
     * Validate a single phone number
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function validateSingle(Request $request): JsonResponse
    {
        $phoneNumber = $request->input('phone_number');
        
        if (empty($phoneNumber)) {
            return response()->json([
                'error' => 'Phone number is required'
            ], 400);
        }

        $result = $this->phoneNumberService->validateSinglePhoneNumber($phoneNumber);

        return response()->json($result);
    }
}