<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles */
        .sidebar {
            transition: all 0.3s ease;
        }
        .task-item:hover {
            background-color: #f3f4f6;
        }
        .task-checkbox:checked + .task-text {
            text-decoration: line-through;
            color: #9ca3af;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="sidebar bg-white w-64 border-r border-gray-200 flex-shrink-0 overflow-y-auto">
        <div class="p-4">
            <div class="flex items-center space-x-3">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b6395d19-9d18-4293-8394-fb0feb75db83.png" alt="ClickUp brand logo - purple gradient with checkmark icon" class="w-8 h-8 rounded">
                <h1 class="text-xl font-bold text-gray-800">WorkNest</h1>
            </div>

            <nav class="mt-10">
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">SPACES</h3>
                    <ul>
                        <li class="mb-2">
                            <a href="#" class="flex items-center px-3 py-2 bg-indigo-50 text-indigo-700 rounded-lg">
                                <i class="fas fa-home mr-3"></i>
                                <span>My Workspace</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">VIEWS</h3>
                    <ul>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="fas fa-list-ul mr-3"></i>
                                <span>List</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="fas fa-th-large mr-3"></i>
                                <span>Board</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="far fa-calendar-alt mr-3"></i>
                                <span>Calendar</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="fas fa-clock mr-3"></i>
                                <span>Time Tracking</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">FOLDERS</h3>
                    <ul>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="far fa-folder mr-3"></i>
                                <span>Design Projects</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="far fa-folder mr-3"></i>
                                <span>Development</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="far fa-folder mr-3"></i>
                                <span>Marketing</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Navigation -->
        <header class="bg-white border-b border-gray-200 py-4 px-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <h2 class="text-lg font-semibold text-gray-800">Projects Dashboard</h2>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="bg-gray-100 rounded-lg py-2 px-4 pl-10 w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-plus mr-2"></i> New Task
                    </button>
                    <div class="relative">
                        <button class="flex items-center space-x-2">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/e3dd5dcd-a946-46a8-a03d-83458f722c40.png" alt="User profile picture - professional headshot of smiling person" class="w-8 h-8 rounded-full">
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Task Area -->
        <main class="flex-1 overflow-y-auto p-6">
            <!-- Task Filters -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex space-x-2">
                    <div class="relative">
                        <select class="bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option>All Tasks</option>
                            <option>Assigned to me</option>
                            <option>Created by me</option>
                        </select>
                    </div>
                    <div class="relative">
                        <select class="bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option>All Status</option>
                            <option>Open</option>
                            <option>In Progress</option>
                            <option>Completed</option>
                        </select>
                    </div>
                    <div class="relative">
                        <select class="bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option>All Priority</option>
                            <option>Urgent</option>
                            <option>High</option>
                            <option>Normal</option>
                        </select>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button class="bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg">
                        <i class="fas fa-sliders-h text-gray-600"></i>
                    </button>
                </div>
            </div>

            <!-- Tasks List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Task List Header -->
                <div class="grid grid-cols-12 bg-gray-50 border-b border-gray-200 p-4">
                    <div class="col-span-1 flex items-center">
                        <input type="checkbox" class="rounded text-indigo-600">
                    </div>
                    <div class="col-span-6 font-medium text-gray-500">Task Name</div>
                    <div class="col-span-2 font-medium text-gray-500">Status</div>
                    <div class="col-span-1 font-medium text-gray-500">Priority</div>
                    <div class="col-span-1 font-medium text-gray-500">Due Date</div>
                    <div class="col-span-1 font-medium text-gray-500">Assignee</div>
                </div>

                <!-- Task Items -->
                <div id="tasks-container">
                    <!-- Task Item 1 -->
                    <div class="task-item grid grid-cols-12 border-b border-gray-200 p-4 hover:bg-gray-50">
                        <div class="col-span-1 flex items-center">
                            <input type="checkbox" class="task-checkbox rounded text-indigo-600">
                        </div>
                        <div class="col-span-6">
                            <div class="flex items-center">
                                <span class="task-text font-medium">Design new homepage layout</span>
                                <div class="ml-2 flex space-x-1">
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">Design</span>
                                    <div class="relative group">
                                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded cursor-pointer flex items-center">
                                            <i class="fas fa-comment-alt text-xs mr-1"></i> 3
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500 mt-1">
                                Need to update the hero section with new imagery and CTA
                            </div>
                        </div>
                        <div class="col-span-2">
                            <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">In Progress</span>
                        </div>
                        <div class="col-span-1">
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">High</span>
                        </div>
                        <div class="col-span-1 text-sm text-gray-600">
                            Today, 5:00 PM
                        </div>
                        <div class="col-span-1">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ecbb6a0e-3ca3-4f27-8442-41c654796269.png" alt="Team member avatar - young female designer with dark hair" class="w-6 h-6 rounded-full">
                        </div>
                    </div>

                    <!-- Task Item 2 -->
                    <div class="task-item grid grid-cols-12 border-b border-gray-200 p-4 hover:bg-gray-50">
                        <div class="col-span-1 flex items-center">
                            <input type="checkbox" class="task-checkbox rounded text-indigo-600">
                        </div>
                        <div class="col-span-6">
                            <div class="flex items-center">
                                <span class="task-text font-medium">Implement user authentication</span>
                                <div class="ml-2 flex space-x-1">
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">Development</span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500 mt-1">
                                Setup JWT authentication for the new API endpoints
                            </div>
                        </div>
                        <div class="col-span-2">
                            <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Review</span>
                        </div>
                        <div class="col-span-1">
                            <span class="px-2 py-1 text-xs bg-purple-100 text-purple-700 rounded">Urgent</span>
                        </div>
                        <div class="col-span-1 text-sm text-gray-600">
                            Tomorrow
                        </div>
                        <div class="col-span-1">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/7c077d93-6528-4783-a9bd-5d485baf398a.png" alt="Team member avatar - senior developer with glasses" class="w-6 h-6 rounded-full">
                        </div>
                    </div>

                    <!-- Task Item 3 -->
                    <div class="task-item grid grid-cols-12 border-b border-gray-200 p-4 hover:bg-gray-50">
                        <div class="col-span-1 flex items-center">
                            <input type="checkbox" class="task-checkbox rounded text-indigo-600" checked>
                        </div>
                        <div class="col-span-6">
                            <div class="flex items-center">
                                <span class="task-text font-medium text-gray-400">Content strategy meeting</span>
                                <div class="ml-2 flex space-x-1">
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">Marketing</span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-400 mt-1">
                                Plan Q3 content calendar and allocate resources
                            </div>
                        </div>
                        <div class="col-span-2">
                            <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">Completed</span>
                        </div>
                        <div class="col-span-1">
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">Normal</span>
                        </div>
                        <div class="col-span-1 text-sm text-gray-400">
                            Yesterday, 2:00 PM
                        </div>
                        <div class="col-span-1">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/af5b04f1-6f49-4ceb-b9d8-ac59a37ab1d9.png" alt="Team member avatar - content manager with curly hair" class="w-6 h-6 rounded-full">
                        </div>
                    </div>

                    <!-- Task Item 4 - This one demonstrates all features -->
                    <div class="task-item grid grid-cols-12 border-b border-gray-200 p-4 hover:bg-gray-50">
                        <div class="col-span-1 flex items-center">
                            <input type="checkbox" class="task-checkbox rounded text-indigo-600">
                        </div>
                        <div class="col-span-6">
                            <div class="flex items-center">
                                <span class="task-text font-medium">Launch product demo page</span>
                                <div class="ml-2 flex space-x-1">
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">Development</span>
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">Marketing</span>
                                    <div class="relative group">
                                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded cursor-pointer flex items-center">
                                            <i class="fas fa-paperclip text-xs mr-1"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500 mt-1">
                                Final review needed before pushing to production
                            </div>
                            <div class="mt-2 flex items-center space-x-2">
                                <div class="flex -space-x-2">
                                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f322d843-b5c7-4992-8697-7e5e8ee2343f.png" alt="Developer team member 1" class="w-5 h-5 rounded-full border-2 border-white">
                                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/5a28fdaa-f803-4d36-ba55-6fcab6c62dc9.png" alt="Developer team member 2" class="w-5 h-5 rounded-full border-2 border-white">
                                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/63d2b398-8d12-4a10-95a1-9d86fdfae59e.png" alt="QA team member" class="w-5 h-5 rounded-full border-2 border-white">
                                </div>
                                <span class="text-xs text-gray-500">3 collaborators</span>
                            </div>
                        </div>
                        <div class="col-span-2">
                            <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full">Blocked</span>
                        </div>
                        <div class="col-span-1">
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">High</span>
                        </div>
                        <div class="col-span-1 text-sm text-gray-600">
                            <div class="relative group">
                                <span class="cursor-pointer">Fri, 12th</span>
                                <div class="absolute z-10 hidden group-hover:block bg-white p-2 shadow-lg rounded border border-gray-200 w-48">
                                    <div class="text-xs text-gray-500">Due: April 12, 2024</div>
                                    <div class="text-xs text-gray-500 mt-1">Created: April 1, 2024</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-1">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/85917fbc-6821-4fe8-8aab-98fdc4b13783.png" alt="Team lead avatar" class="w-6 h-6 rounded-full">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Controls -->
            <div class="flex justify-between items-center mt-4">
                <div class="text-sm text-gray-500">
                    Showing 4 of 27 tasks
                </div>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-100">
                        Previous
                    </button>
                    <button class="px-3 py-1 border border-gray-300 rounded-lg bg-gray-100 hover:bg-gray-200">
                        Next
                    </button>
                </div>
            </div>
        </main>
    </div>

    <!-- Right Panel - Task Details (Hidden by default) -->
    <div id="task-detail" class="hidden w-96 bg-white border-l border-gray-200 overflow-y-auto">
        <div class="p-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold">Task Details</h3>
                <button id="close-detail" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="mt-4">
                <input type="text" value="Launch product demo page" class="w-full p-2 border-b border-gray-200 focus:outline-none focus:border-indigo-500 text-lg font-medium">

                <div class="mt-4">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">Status</label>
                        <select class="bg-white border border-gray-300 rounded px-2 py-1 text-sm">
                            <option>Open</option>
                            <option selected>In Progress</option>
                            <option>Completed</option>
                            <option>Blocked</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">Priority</label>
                        <select class="bg-white border border-gray-300 rounded px-2 py-1 text-sm">
                            <option>Low</option>
                            <option>Normal</option>
                            <option selected>High</option>
                            <option>Urgent</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">Due Date</label>
                        <input type="date" class="bg-white border border-gray-300 rounded px-2 py-1 text-sm" value="2024-04-12">
                    </div>
                    
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">Assignee</label>
                        <div class="relative">
                            <button class="flex items-center space-x-1">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f08b9586-2474-41ed-8604-6edc5e277a14.png" alt="Assigned team member preview" class="w-6 h-6 rounded-full">
                                <span class="text-sm">John D.</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                    <div class="border border-gray-200 rounded p-3 bg-gray-50">
                        <textarea class="w-full bg-transparent focus:outline-none resize-none text-sm" rows="4">Final review needed before pushing to production. Please check:
- All links work
- Mobile responsiveness
- Performance metrics
- SEO tags</textarea>
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Comments</h4>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-2">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/5435bfcd-7ce0-44f7-818a-f1d6e4c41e7d.png" alt="Commenter profile image - team member" class="w-8 h-8 rounded-full mt-1">
                            <div class="flex-1 bg-gray-50 rounded-lg p-3">
                                <div class="flex justify-between items-start">
                                    <span class="text-sm font-medium">Sarah M.</span>
                                    <span class="text-xs text-gray-500">2d ago</span>
                                </div>
                                <p class="text-sm mt-1">I've reviewed the mobile version and found some alignment issues on smaller screens.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-2">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2d3d1f73-05c6-4f94-9409-ff18c75d43b5.png" alt="Commenter profile image - team member" class="w-8 h-8 rounded-full mt-1">
                            <div class="flex-1 bg-gray-50 rounded-lg p-3">
                                <div class="flex justify-between items-start">
                                    <span class="text-sm font-medium">Alex K.</span>
                                    <span class="text-xs text-gray-500">1d ago</span>
                                </div>
                                <p class="text-sm mt-1">The performance looks good overall. Lighthouse score is 92.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center space-x-2">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/7508a94a-6fbc-46ea-a526-48b5c22e9ddd.png" alt="Current user profile image - for new comment" class="w-8 h-8 rounded-full">
                        <input type="text" placeholder="Write a comment..." class="flex-1 border border-gray-300 rounded-full px-3 py-2 text-sm focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Attachments</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between p-2 border border-gray-200 rounded-lg">
                            <div class="flex items-center space-x-2">
                                <i class="far fa-file-pdf text-red-500"></i>
                                <div>
                                    <p class="text-sm">Technical_specs.pdf</p>
                                    <p class="text-xs text-gray-500">2.4 MB</p>
                                </div>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-2 border border-gray-200 rounded-lg">
                            <div class="flex items-center space-x-2">
                                <i class="far fa-image text-blue-500"></i>
                                <div>
                                    <p class="text-sm">Design_mockup.png</p>
                                    <p class="text-xs text-gray-500">1.2 MB</p>
                                </div>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                    <button class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 flex items-center">
                        <i class="fas fa-plus mr-1"></i> Add attachment
                    </button>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Activity</h4>
                    <div class="space-y-3">
                        <div class="flex space-x-2">
                            <div class="flex flex-col items-center">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/59a56df4-0141-4c86-bc65-6cede5cdc926.png" alt="Activity user profile image" class="w-6 h-6 rounded-full">
                                <div class="h-full w-px bg-gray-300 my-1"></div>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm">
                                    <span class="font-medium">John D.</span> changed status to <span class="font-medium">In Progress</span>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Yesterday, 3:42 PM</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <div class="flex flex-col items-center">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/3004005d-e9cd-4f4e-a7b8-39423ddf5be9.png" alt="Activity user profile image" class="w-6 h-6 rounded-full">
                                <div class="h-full w-px bg-gray-300 my-1"></div>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm">
                                    <span class="font-medium">Sarah M.</span> added 2 attachments
                                </p>
                                <p class="text-xs text-gray-500 mt-1">2 days ago</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <div class="flex flex-col items-center">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/549743f2-0af2-4fc2-b673-3f046435d6e8.png" alt="Activity user profile image" class="w-6 h-6 rounded-full">
                                <div class="h-full w-px bg-gray-300 my-1"></div>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm">
                                    <span class="font-medium">Alex K.</span> assigned task to <span class="font-medium">John D.</span>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">April 1, 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple interaction for the demo
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle task completion
            document.querySelectorAll('.task-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const taskText = this.closest('.task-item').querySelector('.task-text');
                    if (this.checked) {
                        taskText.classList.add('line-through', 'text-gray-400');
                    } else {
                        taskText.classList.remove('line-through', 'text-gray-400');
                    }
                });
            });

            // Toggle task detail panel (for demo purposes)
            const taskItems = document.querySelectorAll('.task-item');
            const taskDetail = document.getElementById('task-detail');
            const closeDetail = document.getElementById('close-detail');

            taskItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    // Don't open detail if clicking on checkbox or link
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'A') return;
                    
                    taskDetail.classList.remove('hidden');
                });
            });

            closeDetail.addEventListener('click', function() {
                taskDetail.classList.add('hidden');
            });
        });
    </script>
</body>
</html>

