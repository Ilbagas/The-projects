<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task - WorkNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles */
        .sidebar {
            transition: all 0.3s ease;
        }
        .input-field {
            border: 1px solid #d1d5db; /* Gray-300 */
        }
        .input-field:focus {
            border-color: #4f46e5; /* Indigo-600 */
            outline: none;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.5); /* Indigo-600 */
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

        <!-- Add Task Form -->
        <main class="flex-1 overflow-y-auto p-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4">Task Details</h3>
                <form>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Task Name</label>
                        <input type="text" class="input-field w-full p-2 rounded-lg" placeholder="Enter task name" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select class="input-field w-full p-2 rounded-lg" required>
                            <option value="">Select Status</option>
                            <option value="Open">Open</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                            <option value="Blocked">Blocked</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                        <select class="input-field w-full p-2 rounded-lg" required>
                            <option value="">Select Priority</option>
                            <option value="Low">Low</option>
                            <option value="Normal">Normal</option>
                            <option value="High">High</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                        <input type="date" class="input-field w-full p-2 rounded-lg" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Assignee</label>
                        <div class="relative">
                            <select class="input-field w-full p-2 rounded-lg" required>
                                <option value="">Select Assignee</option>
                                <option value="John D.">John D.</option>
                                <option value="Sarah M.">Sarah M.</option>
                                <option value="Alex K.">Alex K.</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea class="input-field w-full p-2 rounded-lg" rows="4" placeholder="Enter task description" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Attachments</label>
                        <input type="file" class="input-field w-full p-2 rounded-lg" multiple>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            <i class="fas fa-plus mr-2"></i> Add Task
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
