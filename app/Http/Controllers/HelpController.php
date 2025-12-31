<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HelpController extends Controller
{
    public function index()
    {
        return Inertia::render('Help/Index', [
            'faqs' => [
                [
                    'question' => 'How do I add a new user?',
                    'answer' => 'Navigate to User Management from the sidebar, then click "Add New User" button. Fill in the form and submit.',
                ],
                [
                    'question' => 'How do I record a transaction?',
                    'answer' => 'Go to Transactions page and click "New Transaction". Choose the type (Income/Expense), enter the amount and details.',
                ],
                [
                    'question' => 'Where can I view analytics?',
                    'answer' => 'Click on Analytics in the sidebar to see charts and statistics about your transactions and users.',
                ],
                [
                    'question' => 'How do I update my profile?',
                    'answer' => 'Go to Settings from the sidebar. You can update your name, email, and password from there.',
                ],
                [
                    'question' => 'How do I logout safely?',
                    'answer' => 'Click the logout icon next to your profile at the bottom of the sidebar. A confirmation dialog will appear.',
                ],
            ],
        ]);
    }
}
