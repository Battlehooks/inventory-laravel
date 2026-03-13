<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Inventory') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --primary-light: #eef2ff;
            --secondary-color: #8b5cf6;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-bg: #f9fafb;
            --border-color: #e5e7eb;
            --text-primary: #111827;
            --text-secondary: #6b7280;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-primary);
            line-height: 1.6;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(138, 92, 246, 0.3), transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(99, 102, 241, 0.2), transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--text-primary) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background: var(--primary-light);
            color: var(--primary-color) !important;
            transform: translateY(-1px);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .bg-white {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
        }

        .rounded-xl {
            border-radius: 16px !important;
        }

        .shadow-sm {
            box-shadow: var(--shadow-lg) !important;
        }

        .border-gray-100 {
            border-color: rgba(229, 231, 235, 0.8) !important;
        }

        table {
            border-collapse: separate;
            border-spacing: 0;
        }

        thead tr {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%) !important;
        }

        thead th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.75rem;
            color: var(--text-secondary);
            padding: 1rem 1.5rem !important;
            border-bottom: 2px solid var(--border-color) !important;
        }

        tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(229, 231, 235, 0.5);
        }

        tbody tr:hover {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.03) 0%, rgba(139, 92, 246, 0.03) 100%) !important;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.1);
        }

        tbody td {
            padding: 1.25rem 1.5rem !important;
            vertical-align: middle;
        }

        .btn, button[type="submit"], a.bg-indigo-600 {
            border-radius: 10px !important;
            font-weight: 600;
            padding: 0.625rem 1.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary, .bg-indigo-600 {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            color: white !important;
            border: none !important;
        }

        .btn-primary:hover, .bg-indigo-600:hover, .hover\:bg-indigo-700:hover {
            background: linear-gradient(135deg, var(--primary-hover) 0%, #7c3aed 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(99, 102, 241, 0.3) !important;
        }

        .btn-primary:active, .bg-indigo-600:active {
            transform: translateY(0);
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            border: 2px solid var(--border-color) !important;
            border-radius: 10px !important;
            padding: 0.75rem 1rem !important;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background: white;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
            transform: translateY(-1px);
        }

        .text-indigo-600 {
            color: var(--primary-color) !important;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .text-indigo-600:hover {
            color: var(--primary-hover) !important;
            text-decoration: none;
        }

        .text-red-600 {
            color: var(--danger-color) !important;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .text-red-600:hover {
            color: #dc2626 !important;
            text-decoration: none;
        }

        .text-green-600 {
            color: var(--success-color) !important;
        }

        .text-yellow-600 {
            color: var(--warning-color) !important;
        }

        .bg-blue-100 {
            background: rgba(99, 102, 241, 0.1) !important;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .text-blue-800 {
            color: var(--primary-color) !important;
        }

        .bg-gray-100 {
            background: #f3f4f6 !important;
        }

        .bg-gray-100:hover, .hover\:bg-gray-200:hover {
            background: #e5e7eb !important;
        }

        h3, .text-lg {
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .p-6 {
            padding: 1.5rem !important;
        }

        @media (min-width: 768px) {
            .p-6 {
                padding: 2rem !important;
            }
        }

        .max-w-2xl {
            max-width: 42rem;
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }

        label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .text-red-500 {
            color: var(--danger-color);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bg-white.rounded-xl {
            animation: fadeInUp 0.5s ease-out;
        }

        .inline-flex.items-center.px-2\.5 {
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .whitespace-nowrap {
            white-space: nowrap;
        }

        .overflow-x-auto {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .overflow-x-auto::-webkit-scrollbar {
            height: 8px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-hover), #7c3aed);
        }

        .grid {
            display: grid;
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        @media (min-width: 768px) {
            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .gap-3 {
            gap: 0.75rem;
        }

        .gap-5 {
            gap: 1.25rem;
        }

        .mb-5 {
            margin-bottom: 1.25rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .flex {
            display: flex;
        }

        .items-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .justify-end {
            justify-content: flex-end;
        }

        .pt-4 {
            padding-top: 1rem;
        }

        .border-t {
            border-top-width: 1px;
        }

        .text-sm {
            font-size: 0.875rem;
        }

        .text-xs {
            font-size: 0.75rem;
        }

        .font-medium {
            font-weight: 500;
        }

        .font-semibold {
            font-weight: 600;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .tracking-wider {
            letter-spacing: 0.05em;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .max-w-xs {
            max-width: 20rem;
        }

        .text-gray-500 {
            color: var(--text-secondary);
        }

        .text-gray-700 {
            color: #374151;
        }

        .text-gray-800 {
            color: #1f2937;
        }

        .text-gray-900 {
            color: #111827;
        }

        .bg-gray-50 {
            background-color: #f9fafb;
        }

        .inline-block {
            display: inline-block;
        }

        .block {
            display: block;
        }

        .w-full {
            width: 100%;
        }

        .mt-1 {
            margin-top: 0.25rem;
        }

        .mr-3 {
            margin-right: 0.75rem;
        }

        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .py-4 {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .rounded-lg {
            border-radius: 0.5rem;
        }

        .rounded-full {
            border-radius: 9999px;
        }

        .divide-y > * + * {
            border-top-width: 1px;
        }

        .divide-gray-100 > * + * {
            border-color: #f3f4f6;
        }

        .transition-colors {
            transition-property: color, background-color, border-color;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .shadow-sm {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .bi {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <x-navbar />

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
