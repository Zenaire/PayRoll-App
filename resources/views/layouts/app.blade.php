<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Config -->
    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['JetBrains Mono', 'monospace'],
                },
            }
        }
    }
    </script>
    
    <style>
    
        /* GLOBAL FONT */
        * {
            font-family: 'JetBrains Mono', monospace;
        }
    
        /* Sidebar Animation */
        #sidebar {
            transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }
    
        /* Nav Hover Animation */
        .nav-link:hover:not(.nav-active) {
            transform: translateX(3px);
        }
    
        /* Nav Transition */
        .nav-link {
            transition:
                background 0.15s ease,
                color 0.15s ease,
                transform 0.15s ease,
                border 0.15s ease;
        }
    
    </style>


    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.toggle('hidden');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
    </script>

    @livewireStyles
</head>
@php
    function activeMenu($route) {
        return request()->is($route)
            ? 'text-white bg-gradient-to-br from-blue-500 to-blue-600 shadow-[0_6px_18px_rgba(59,130,246,0.28),0_2px_6px_rgba(37,99,235,0.20)]'
            : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600';
    }
@endphp
<body class="bg-gray-100 font-sans">

<!-- Mobile overlay -->
<div id="sidebar-overlay"
     onclick="closeSidebar()"
     class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-40 md:hidden">
</div>

<div class="flex h-screen overflow-hidden">

    <!-- ══════════════════════════════════════════
         SIDEBAR
    ══════════════════════════════════════════ -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-50
                  w-[235px]
                  -translate-x-full
                  md:translate-x-0
                  bg-gray-200
                  border-r border-gray-300
                  flex flex-col
                  font-sans
                  shadow-sm">

        <!-- ── Brand ── -->
        <div class="flex items-center gap-3 px-5 pt-8 pb-6 border-b border-gray-300">

            <!-- Brand Text -->
            <div class="leading-tight">
                <p class="text-[14px] font-bold text-gray-800 tracking-tight">
                    AdminKit
                </p>

                <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mt-[2px]">
                    Control Panel
                </p>
            </div>

        </div>

        <!-- Section Label -->
        <p class="px-5 pt-5 pb-2 text-[10px]
                  uppercase tracking-[0.2em]
                  text-gray-400 font-semibold">
            Navigation
        </p>

        <!-- ── Navigation ── -->
        <nav class="flex-1 flex flex-col gap-1 px-3 overflow-y-auto">

            <!-- Dashboard -->
            <a href="/admin"
               class="{{ activeMenu('admin') }}
                      nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-[13px] font-medium">

                Dashboard
            </a>

            <!-- Users -->
            <a href="/user"
               class="{{ activeMenu('user') }}
                      nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-[13px] font-medium">

                Users
            </a>

            <!-- Position -->
            <a href="/position"
               class="{{ activeMenu('position') }}
                      nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-[13px] font-medium">

                Position
            </a>

            <!-- Employee -->
            <a href="/employee"
               class="{{ activeMenu('employee') }}
                      nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-[13px] font-medium">

                Employee
            </a>

            <!-- Payroll -->
            <a href="/payroll"
               class="{{ activeMenu('payroll') }}
                      nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-[13px] font-medium">

                Payroll
            </a>

            <!-- Attendance -->
            <a href="/admin.attendance"
               class="{{ activeMenu('attendance') }}
                      nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-[13px] font-medium">


                Attendance
            </a>

        </nav>

        <!-- Divider -->
        <div class="mx-4 my-3 h-px bg-gray-300"></div>

        <!-- Logout -->
        <div class="px-3 pb-6">

            <a href="/logout"
               class="nav-link
                      flex items-center gap-3
                      px-3 py-3
                      rounded-xl
                      text-red-500
                      hover:bg-red-50
                      hover:text-red-600
                      text-[13px] font-medium">

                <svg class="w-[18px] h-[18px] shrink-0 opacity-80"
                     viewBox="0 0 20 20"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M13.5 14.5l3-4.5-3-4.5"/>
                    <path d="M16.5 10H7.5"/>
                    <path d="M7.5 17H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3.5"/>

                </svg>

                Logout
            </a>

        </div>

    </aside>

    <!-- ══ END SIDEBAR ══ -->


    <!-- ══════════════════════════════════════════
         MAIN CONTENT
    ══════════════════════════════════════════ -->
    <div class="flex-1 flex flex-col md:ml-[235px] min-w-0 bg-gray-100">

    <!-- Navbar -->
    <header class="sticky top-0 z-30
                   bg-white/90 backdrop-blur-md
                   border-b border-gray-200
                   px-5 py-3.5
                   flex items-center justify-between">

        <!-- Mobile hamburger -->
        <button onclick="toggleSidebar()"
                class="md:hidden
                       w-10 h-10
                       rounded-xl
                       flex items-center justify-center
                       text-gray-600
                       hover:bg-blue-50
                       hover:text-blue-600
                       transition-all duration-150">

            <svg width="20" height="20"
                 viewBox="0 0 20 20"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round">

                <path d="M3 5.5h14M3 10h14M3 14.5h14"/>

            </svg>

        </button>

        <!-- Title -->
        <h1 class="text-[15px]
                   font-bold
                   text-gray-800
                   tracking-tight">
            Dashboard
        </h1>

        <!-- User info -->
        <div class="flex items-center gap-3">

            <span class="hidden sm:block
                         text-[13px]
                         text-gray-500
                         font-medium">
                {{ Auth::user()->email }}
            </span>

            <form id="uploadForm"
                  action="{{ route('profile.upload') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- hidden input -->
                <input
                    type="file"
                    name="image"
                    id="imageInput"
                    class="hidden"
                    accept="image/*"
                >

                <!-- avatar -->
                <img
                    src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : 'https://i.pravatar.cc/40' }}"
                    onclick="document.getElementById('imageInput').click()"
                    class="w-10 h-10
                           rounded-full
                           border-2 border-blue-200
                           object-cover
                           cursor-pointer
                           hover:scale-105
                           hover:border-blue-400
                           transition-all duration-150"
                    alt="Avatar"
                >

            </form>

        </div>

    </header>
    
    <!-- Upload Loading -->
    <div
        id="uploadLoading"
        class="hidden fixed inset-0
               bg-black/40 backdrop-blur-sm
               z-50
               flex items-center justify-center"
    >

        <div class="bg-white
                    px-8 py-6
                    rounded-3xl
                    border border-gray-200
                    shadow-xl
                    flex flex-col items-center gap-4">

            <svg class="animate-spin h-8 w-8 text-blue-500"
                 viewBox="0 0 24 24"
                 fill="none">

                <circle
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"
                    class="opacity-25">
                </circle>

                <path
                    fill="currentColor"
                    class="opacity-75"
                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                </path>

            </svg>

            <div class="text-center">

                <h3 class="font-semibold text-gray-700">
                    Uploading Photo
                </h3>

                <p class="text-sm text-gray-400">
                    Please wait a moment...
                </p>

            </div>

        </div>

    </div>

    <!-- Content -->
    <main class="flex-1 overflow-y-auto p-6 bg-gray-100">
        @yield('content')
    </main>

</div>

</div>

<script>
    const imageInput = document.getElementById('imageInput');
    const uploadLoading = document.getElementById('uploadLoading');

    if (imageInput) {
        imageInput.addEventListener('change', function () {

            // show loading
            uploadLoading.classList.remove('hidden');

            // smooth effect
            uploadLoading.classList.add('opacity-0');

            setTimeout(() => {
                uploadLoading.classList.remove('opacity-0');
                uploadLoading.classList.add('opacity-100');
            }, 10);

            // submit form
            document.getElementById('uploadForm').submit();
        });
    }
</script>

@livewireScripts
</body>
</html>