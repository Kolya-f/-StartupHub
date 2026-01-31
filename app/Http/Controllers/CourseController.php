<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $isLoggedIn = Auth::check();
        
        $courses = [
            [
                'id' => 1,
                'title' => 'Idea Validation Bootcamp',
                'description' => 'This course will walk you through the steps to evaluate your startup idea: research, expert validation, customer discovery, and crafting an elevator pitch.',
                'progress' => 28,
                'completed_lessons' => 0,
                'total_lessons' => 5,
                'duration' => '2h 15m',
                'modules' => 5,
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ],
            [
                'id' => 2,
                'title' => 'Finding Investors',
                'description' => 'Learn how to find, pitch, and secure funding from angel investors and venture capitalists.',
                'progress' => 50,
                'completed_lessons' => 5,
                'total_lessons' => 10,
                'duration' => '3h 30m',
                'modules' => 4,
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ],
            [
                'id' => 3,
                'title' => 'Pitch Deck Bootcamp',
                'description' => 'This course will guide you through defining the key information you\'ll need to build a Pitch Deck for your startup.',
                'progress' => 15,
                'completed_lessons' => 2,
                'total_lessons' => 12,
                'duration' => '4h 20m',
                'modules' => 6,
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ],
            [
                'id' => 4,
                'title' => 'How Funding Works',
                'description' => 'Understand the complete startup funding lifecycle from pre-seed to IPO.',
                'progress' => 0,
                'completed_lessons' => 0,
                'total_lessons' => 8,
                'duration' => '2h 45m',
                'modules' => 4,
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ],
            [
                'id' => 5,
                'title' => 'Product MVP',
                'description' => 'Learn how to build, test, and iterate on your minimum viable product.',
                'progress' => 75,
                'completed_lessons' => 9,
                'total_lessons' => 12,
                'duration' => '3h 15m',
                'modules' => 5,
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ],
            [
                'id' => 6,
                'title' => 'Startup Financials',
                'description' => 'Master startup accounting, financial projections, and investor metrics.',
                'progress' => 40,
                'completed_lessons' => 4,
                'total_lessons' => 10,
                'duration' => '3h 50m',
                'modules' => 5,
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ]
        ];

        return view('courses.index', compact('courses', 'isLoggedIn'));
    }

    public function show($id)
    {
        $isLoggedIn = Auth::check();
        
        $courses = [
            1 => [
                'id' => 1,
                'title' => 'Idea Validation Bootcamp',
                'description' => 'This course will walk you through the steps to evaluate your startup idea: research, expert validation, customer discovery, and crafting an elevator pitch.',
                'progress' => 28,
                'completed_lessons' => 0,
                'total_lessons' => 5,
                'duration' => '2h 15m',
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Introduction',
                        'completed' => true,
                        'lessons' => [
                            ['id' => 1, 'title' => 'Introduction', 'duration' => '5m', 'completed' => true],
                            ['id' => 2, 'title' => 'Problem Statement', 'duration' => '6m', 'completed' => true],
                            ['id' => 3, 'title' => 'Total Addressable Market', 'duration' => '6m', 'completed' => true],
                            ['id' => 4, 'title' => 'Current Solutions & Competition', 'duration' => '6m', 'completed' => false],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Research',
                        'completed' => false,
                        'lessons' => [
                            ['id' => 5, 'title' => 'Finding Qualified Experts', 'duration' => '11m', 'completed' => false],
                            ['id' => 6, 'title' => 'Crafting Important Questions', 'duration' => '5m', 'completed' => false],
                            ['id' => 7, 'title' => 'Analyzing Your Results', 'duration' => '1m', 'completed' => false],
                        ]
                    ]
                ]
            ],
            2 => [
                'id' => 2,
                'title' => 'Finding Investors',
                'description' => 'Learn how to find, pitch, and secure funding from angel investors and venture capitalists.',
                'progress' => 50,
                'completed_lessons' => 5,
                'total_lessons' => 10,
                'duration' => '3h 30m',
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Investor Types',
                        'completed' => true,
                        'lessons' => [
                            ['id' => 1, 'title' => 'Angel Investors vs VCs', 'duration' => '16m', 'completed' => true],
                            ['id' => 2, 'title' => 'Finding Angel Investors', 'duration' => '20m', 'completed' => true],
                            ['id' => 3, 'title' => 'VC Firm Structures', 'duration' => '18m', 'completed' => true],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pitching Strategies',
                        'completed' => false,
                        'lessons' => [
                            ['id' => 4, 'title' => 'The Perfect Investor Pitch', 'duration' => '25m', 'completed' => false],
                            ['id' => 5, 'title' => 'Investor Meeting Strategies', 'duration' => '22m', 'completed' => false],
                            ['id' => 6, 'title' => 'Follow-up Techniques', 'duration' => '15m', 'completed' => false],
                        ]
                    ],
                    [
                        'id' => 3,
                        'title' => 'Funding Documents',
                        'completed' => false,
                        'lessons' => [
                            ['id' => 7, 'title' => 'Term Sheet Basics', 'duration' => '30m', 'completed' => false],
                            ['id' => 8, 'title' => 'Due Diligence Preparation', 'duration' => '25m', 'completed' => false],
                            ['id' => 9, 'title' => 'Closing the Round', 'duration' => '20m', 'completed' => false],
                            ['id' => 10, 'title' => 'Post-Investment Relations', 'duration' => '19m', 'completed' => false],
                        ]
                    ]
                ]
            ],
            3 => [
                'id' => 3,
                'title' => 'Pitch Deck Bootcamp',
                'description' => 'This course will guide you through defining the key information you\'ll need to build a Pitch Deck for your startup.',
                'progress' => 15,
                'completed_lessons' => 2,
                'total_lessons' => 12,
                'duration' => '4h 20m',
                'first_lesson_id' => 1,
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Introduction',
                        'completed' => true,
                        'lessons' => [
                            ['id' => 1, 'title' => 'What is a Pitch Deck?', 'duration' => '10m', 'completed' => true],
                            ['id' => 2, 'title' => 'The 10/20/30 Rule', 'duration' => '15m', 'completed' => true],
                            ['id' => 3, 'title' => 'Common Mistakes', 'duration' => '12m', 'completed' => false],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Core Slides',
                        'completed' => false,
                        'lessons' => [
                            ['id' => 4, 'title' => 'Problem & Solution', 'duration' => '20m', 'completed' => false],
                            ['id' => 5, 'title' => 'Market Size', 'duration' => '18m', 'completed' => false],
                            ['id' => 6, 'title' => 'Business Model', 'duration' => '22m', 'completed' => false],
                            ['id' => 7, 'title' => 'Traction & Metrics', 'duration' => '25m', 'completed' => false],
                        ]
                    ]
                ]
            ],
            6 => [
                'id' => 6,
                'title' => 'Startup Financials',
                'description' => 'Master startup accounting, financial projections, and investor metrics.',
                'progress' => 40,
                'completed_lessons' => 4,
                'total_lessons' => 10,
                'duration' => '3h 50m',
                'first_lesson_id' => 1,
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Financial Basics',
                        'completed' => true,
                        'lessons' => [
                            ['id' => 1, 'title' => 'Accounting Principles', 'duration' => '25m', 'completed' => true],
                            ['id' => 2, 'title' => 'Financial Statements', 'duration' => '30m', 'completed' => true],
                            ['id' => 3, 'title' => 'Cash Flow Management', 'duration' => '20m', 'completed' => true],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Valuation Methods',
                        'completed' => false,
                        'lessons' => [
                            ['id' => 4, 'title' => 'How startups are valued by investors', 'duration' => '25m', 'completed' => false],
                            ['id' => 5, 'title' => 'Comparable Company Analysis', 'duration' => '22m', 'completed' => false],
                            ['id' => 6, 'title' => 'Discounted Cash Flow', 'duration' => '28m', 'completed' => false],
                        ]
                    ]
                ]
            ]
        ];

        $course = $courses[$id] ?? $courses[1];
        
        return view('courses.show', compact('course', 'isLoggedIn'));
    }

    public function lesson($id, $lessonId)
    {
        $isLoggedIn = Auth::check();
        
        // Define different YouTube IDs for each course
        $courseYoutubeIds = [
            3 => [
                1 => 'nIITREdOgSg', // What is a Pitch Deck?
                2 => 'nIITREdOgSg', // The 10/20/30 Rule
                3 => 'nIITREdOgSg', // Common Mistakes
                4 => 'nIITREdOgSg', // Problem & Solution
                5 => 'nIITREdOgSg', // Market Size
                6 => 'nIITREdOgSg', // Business Model
                7 => 'nIITREdOgSg', // Traction & Metrics
            ],
            6 => [
                1 => '1cKvMZOJeeE', // Accounting Principles
                2 => '1cKvMZOJeeE', // Financial Statements
                3 => '1cKvMZOJeeE', // Cash Flow Management
                4 => 'QOik-wo_uQE', // How startups are valued by investors
                5 => 'QOik-wo_uQE', // Comparable Company Analysis
                6 => 'QOik-wo_uQE', // Discounted Cash Flow
            ],
            // Default for other courses
            'default' => [
                1 => 'ta4xgd4naM8',
                2 => 'ta4xgd4naM8',
                3 => 'ta4xgd4naM8',
                4 => 'ta4xgd4naM8',
                5 => 'ta4xgd4naM8',
                6 => 'ta4xgd4naM8',
                7 => 'ta4xgd4naM8',
            ]
        ];

        // Get YouTube ID for this specific course and lesson
        $youtubeId = $courseYoutubeIds[$id][$lessonId] ?? 
                    $courseYoutubeIds['default'][$lessonId] ?? 
                    'ta4xgd4naM8';

        // Base course data with all required fields
        $courses = [
            1 => [
                'id' => 1,
                'title' => 'Idea Validation Bootcamp',
                'progress' => 28,
                'completed_lessons' => 0,
                'total_lessons' => 5,
                'duration' => '2h 15m',
                'first_lesson_id' => 1,
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Introduction',
                        'lessons' => [
                            ['id' => 1, 'title' => 'Introduction', 'duration' => '5m', 'description' => 'Course overview and objectives', 'completed' => true],
                            ['id' => 2, 'title' => 'Problem Statement', 'duration' => '6m', 'description' => 'How to define and articulate your problem', 'completed' => true],
                            ['id' => 3, 'title' => 'Total Addressable Market', 'duration' => '6m', 'description' => 'Calculating and presenting your TAM', 'completed' => true],
                            ['id' => 4, 'title' => 'Current Solutions & Competition', 'duration' => '6m', 'description' => 'Analyzing existing solutions in the market', 'completed' => false],
                        ]
                    ]
                ]
            ],
            2 => [
                'id' => 2,
                'title' => 'Finding Investors',
                'progress' => 50,
                'completed_lessons' => 5,
                'total_lessons' => 10,
                'duration' => '3h 30m',
                'first_lesson_id' => 1,
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Investor Types',
                        'lessons' => [
                            ['id' => 1, 'title' => 'Angel Investors vs VCs', 'duration' => '16m', 'description' => 'Understanding different types of investors', 'completed' => true],
                            ['id' => 2, 'title' => 'Finding Angel Investors', 'duration' => '20m', 'description' => 'Strategies to locate and connect with angels', 'completed' => true],
                            ['id' => 3, 'title' => 'VC Firm Structures', 'duration' => '18m', 'description' => 'How venture capital firms operate', 'completed' => true],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pitching Strategies',
                        'lessons' => [
                            ['id' => 4, 'title' => 'The Perfect Investor Pitch', 'duration' => '25m', 'description' => 'Crafting a compelling investment pitch', 'completed' => false],
                            ['id' => 5, 'title' => 'Investor Meeting Strategies', 'duration' => '22m', 'description' => 'How to prepare for and conduct investor meetings', 'completed' => false],
                            ['id' => 6, 'title' => 'Follow-up Techniques', 'duration' => '15m', 'description' => 'Effective follow-up after investor meetings', 'completed' => false],
                        ]
                    ]
                ]
            ],
            3 => [
                'id' => 3,
                'title' => 'Pitch Deck Bootcamp',
                'progress' => 15,
                'completed_lessons' => 2,
                'total_lessons' => 12,
                'duration' => '4h 20m',
                'first_lesson_id' => 1,
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Introduction',
                        'lessons' => [
                            ['id' => 1, 'title' => 'What is a Pitch Deck?', 'duration' => '10m', 'description' => 'Introduction to pitch decks and their importance', 'completed' => true],
                            ['id' => 2, 'title' => 'The 10/20/30 Rule', 'duration' => '15m', 'description' => 'Guy Kawasaki\'s famous presentation rule', 'completed' => true],
                            ['id' => 3, 'title' => 'Common Mistakes', 'duration' => '12m', 'description' => 'Avoiding typical pitch deck errors', 'completed' => false],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Core Slides',
                        'lessons' => [
                            ['id' => 4, 'title' => 'Problem & Solution', 'duration' => '20m', 'description' => 'Defining the problem and presenting your solution', 'completed' => false],
                            ['id' => 5, 'title' => 'Market Size', 'duration' => '18m', 'description' => 'Calculating and presenting market opportunity', 'completed' => false],
                            ['id' => 6, 'title' => 'Business Model', 'duration' => '22m', 'description' => 'Explaining how your startup makes money', 'completed' => false],
                            ['id' => 7, 'title' => 'Traction & Metrics', 'duration' => '25m', 'description' => 'Showing growth and key performance indicators', 'completed' => false],
                        ]
                    ]
                ]
            ],
            6 => [
                'id' => 6,
                'title' => 'Startup Financials',
                'progress' => 40,
                'completed_lessons' => 4,
                'total_lessons' => 10,
                'duration' => '3h 50m',
                'first_lesson_id' => 1,
                'modules' => [
                    [
                        'id' => 1,
                        'title' => 'Financial Basics',
                        'lessons' => [
                            ['id' => 1, 'title' => 'Accounting Principles', 'duration' => '25m', 'description' => 'Basic accounting concepts for startups', 'completed' => true],
                            ['id' => 2, 'title' => 'Financial Statements', 'duration' => '30m', 'description' => 'Understanding income statements, balance sheets, and cash flow', 'completed' => true],
                            ['id' => 3, 'title' => 'Cash Flow Management', 'duration' => '20m', 'description' => 'Managing cash flow for startup survival', 'completed' => true],
                        ]
                    ],
                    [
                        'id' => 2,
                        'title' => 'Valuation Methods',
                        'lessons' => [
                            ['id' => 4, 'title' => 'How startups are valued by investors', 'duration' => '25m', 'description' => 'Different methods investors use to value startups', 'completed' => false],
                            ['id' => 5, 'title' => 'Comparable Company Analysis', 'duration' => '22m', 'description' => 'Valuing your startup based on similar companies', 'completed' => false],
                            ['id' => 6, 'title' => 'Discounted Cash Flow', 'duration' => '28m', 'description' => 'Using DCF analysis for startup valuation', 'completed' => false],
                        ]
                    ]
                ]
            ]
        ];

        $course = $courses[$id] ?? [
            'id' => $id,
            'title' => 'Course Not Found',
            'progress' => 0,
            'completed_lessons' => 0,
            'total_lessons' => 0,
            'duration' => '0h',
            'first_lesson_id' => 1,
            'modules' => []
        ];
        
        // Find current lesson
        $currentLesson = null;
        $prevLesson = null;
        $nextLesson = null;
        $currentLessonId = (int)$lessonId;

        foreach ($course['modules'] as $module) {
            foreach ($module['lessons'] as $index => $lesson) {
                if ($lesson['id'] == $currentLessonId) {
                    $currentLesson = $lesson;
                    $currentLesson['youtube_id'] = $youtubeId;
                    $currentLesson['content'] = $this->generateLessonContent($lesson['title']);
                    
                    // Find previous lesson
                    if ($index > 0) {
                        $prevLesson = $module['lessons'][$index - 1];
                    } else {
                        // Look in previous module
                        $moduleIndex = array_search($module, $course['modules']);
                        if ($moduleIndex > 0) {
                            $prevModule = $course['modules'][$moduleIndex - 1];
                            $prevLesson = end($prevModule['lessons']);
                        }
                    }
                    
                    // Find next lesson
                    if ($index < count($module['lessons']) - 1) {
                        $nextLesson = $module['lessons'][$index + 1];
                    } else {
                        // Look in next module
                        $moduleIndex = array_search($module, $course['modules']);
                        if ($moduleIndex < count($course['modules']) - 1) {
                            $nextModule = $course['modules'][$moduleIndex + 1];
                            $nextLesson = $nextModule['lessons'][0] ?? null;
                        }
                    }
                    
                    break 2;
                }
            }
        }

        if (!$currentLesson) {
            $currentLesson = [
                'id' => $lessonId,
                'title' => 'Lesson not found',
                'duration' => '0m',
                'description' => 'This lesson does not exist',
                'youtube_id' => 'ta4xgd4naM8',
                'content' => '<p>Lesson content not available.</p>'
            ];
        }

        return view('courses.show', [
            'course' => $course,
            'lesson' => $currentLesson, // For compatibility with old template
            'currentLesson' => $currentLesson,
            'prevLesson' => $prevLesson,
            'nextLesson' => $nextLesson,
            'isLoggedIn' => $isLoggedIn
        ]);
    }

    public function begin($id)
    {
        $course = [
            1 => ['first_lesson_id' => 1],
            2 => ['first_lesson_id' => 1],
            3 => ['first_lesson_id' => 1],
            6 => ['first_lesson_id' => 1],
        ][$id] ?? ['first_lesson_id' => 1];

        return redirect()->route('courses.lesson', ['id' => $id, 'lessonId' => $course['first_lesson_id']]);
    }

    public function markLessonCompleted(Request $request)
    {
        try {
            $courseId = $request->input('course_id');
            $lessonId = $request->input('lesson_id');
            
            // In a real app, you would save this to the database
            // For now, just return success
            
            return response()->json([
                'success' => true,
                'progress' => 50, // This would be calculated from the database
                'completed_lessons' => 5, // This would come from the database
                'message' => 'Lesson marked as completed!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markAllCompleted(Request $request)
    {
        try {
            return response()->json([
                'success' => true,
                'progress' => 100,
                'completed_lessons' => 12,
                'message' => 'All lessons marked as completed!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generateLessonContent($title)
    {
        $contentTemplates = [
            'What is a Pitch Deck?' => '
                <h3>Understanding Pitch Decks</h3>
                <p>A pitch deck is a brief presentation that provides your audience with a quick overview of your business plan. It is typically used during face-to-face or online meetings with potential investors, customers, partners, and co-founders.</p>
                
                <h3>Key Elements</h3>
                <ul>
                    <li><strong>Problem:</strong> What pain point are you solving?</li>
                    <li><strong>Solution:</strong> How does your product/service solve this?</li>
                    <li><strong>Market Size:</strong> Total addressable market (TAM)</li>
                    <li><strong>Business Model:</strong> How you make money</li>
                    <li><strong>Traction:</strong> Current progress and metrics</li>
                    <li><strong>Team:</strong> Who is behind the company</li>
                    <li><strong>Ask:</strong> What you need from investors</li>
                </ul>
            ',
            'How startups are valued by investors' => '
                <h3>Startup Valuation Methods</h3>
                <p>Valuing a startup is both an art and a science. Unlike public companies with established earnings, startups often have limited financial history, making valuation more challenging.</p>
                
                <h3>Common Valuation Approaches</h3>
                <ul>
                    <li><strong>Comparable Analysis:</strong> Comparing to similar funded startups</li>
                    <li><strong>Discounted Cash Flow:</strong> Projecting future cash flows</li>
                    <li><strong>Venture Capital Method:</strong> Based on expected return at exit</li>
                    <li><strong>Berkus Method:</strong> Qualitative assessment of key factors</li>
                    <li><strong>Risk Factor Summation:</strong> Adjusting for various risk factors</li>
                </ul>
                
                <h3>Factors Influencing Valuation</h3>
                <p>Market conditions, team experience, traction, intellectual property, competitive landscape, and growth potential all play significant roles in determining startup valuation.</p>
            ',
            'Accounting Principles' => '
                <h3>Fundamental Accounting Concepts</h3>
                <p>Understanding basic accounting principles is crucial for startup founders to manage finances effectively and communicate with investors.</p>
                
                <h3>Key Principles</h3>
                <ul>
                    <li><strong>Revenue Recognition:</strong> When to record revenue</li>
                    <li><strong>Matching Principle:</strong> Matching expenses with revenues</li>
                    <li><strong>Accrual Basis:</strong> Recording transactions when they occur</li>
                    <li><strong>Going Concern:</strong> Assuming business will continue operating</li>
                    <li><strong>Consistency:</strong> Using same methods over time</li>
                </ul>
            ',
            'default' => '
                <h3>About This Lesson</h3>
                <p>This lesson covers important concepts and practical applications related to ' . $title . '. Watch the video above for detailed instruction and follow along with the examples provided.</p>
                
                <h3>Key Takeaways</h3>
                <ul>
                    <li>Understand the core concepts presented in the video</li>
                    <li>Apply these concepts to your startup situation</li>
                    <li>Complete the exercises to reinforce learning</li>
                    <li>Prepare questions for the next mentoring session</li>
                </ul>
                
                <h3>Additional Resources</h3>
                <p>For further reading, consider exploring related articles on our platform or scheduling a one-on-one consultation with our experts.</p>
            '
        ];

        return $contentTemplates[$title] ?? $contentTemplates['default'];
    }
}
