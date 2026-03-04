<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Tracker - Manage Your Money Wisely</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                    💰
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Finance Tracker</h1>
            </div>
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('transactions.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 font-semibold">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="max-w-6xl mx-auto px-4 py-20">
            <div class="text-center mb-16">
                <h2 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
                    Take Control of Your Finances
                </h2>
                <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                    Track your expenses, manage savings, and monitor income all in one place. Make smarter financial decisions with our intuitive finance tracker.
                </p>
                @guest
                    <div class="flex gap-4 justify-center">
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold text-lg">
                            Start for Free
                        </a>
                        <a href="{{ route('login') }}" class="border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-8 py-3 rounded-lg font-bold text-lg">
                            Sign In
                        </a>
                    </div>
                @endguest
            </div>
        </section>

        <!-- Features Section -->
        <section class="bg-white py-20">
            <div class="max-w-6xl mx-auto px-4">
                <h3 class="text-4xl font-bold text-gray-900 text-center mb-16">
                    Powerful Features
                </h3>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-blue-50 p-8 rounded-lg border-2 border-blue-200">
                        <div class="text-4xl mb-4">📊</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Track Expenses</h4>
                        <p class="text-gray-600">
                            Log every expense with category, amount, and date. Stay aware of where your money is going.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-green-50 p-8 rounded-lg border-2 border-green-200">
                        <div class="text-4xl mb-4">💚</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Monitor Savings</h4>
                        <p class="text-gray-600">
                            Track your savings goals and watch them grow. Celebrate milestones as you save more.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-purple-50 p-8 rounded-lg border-2 border-purple-200">
                        <div class="text-4xl mb-4">📈</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Income Management</h4>
                        <p class="text-gray-600">
                            Record multiple income sources and monitor your total earnings in one dashboard.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-orange-50 p-8 rounded-lg border-2 border-orange-200">
                        <div class="text-4xl mb-4">🎯</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Smart Summary</h4>
                        <p class="text-gray-600">
                            Get instant overview cards showing total income, expenses, and savings at a glance.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-cyan-50 p-8 rounded-lg border-2 border-cyan-200">
                        <div class="text-4xl mb-4">✏️</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Easy Editing</h4>
                        <p class="text-gray-600">
                            Edit or delete transactions anytime. Your data is always under your control.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-pink-50 p-8 rounded-lg border-2 border-pink-200">
                        <div class="text-4xl mb-4">🔒</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Secure & Private</h4>
                        <p class="text-gray-600">
                            Your financial data is encrypted and stored securely. Only you can see your information.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="max-w-6xl mx-auto px-4 py-20">
            <h3 class="text-4xl font-bold text-gray-900 text-center mb-16">
                How It Works
            </h3>

            <div class="grid md:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mx-auto mb-4">
                        1
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Sign Up</h4>
                    <p class="text-gray-600">
                        Create your free account in minutes
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mx-auto mb-4">
                        2
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Add Transactions</h4>
                    <p class="text-gray-600">
                        Log your income, expenses, and savings
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mx-auto mb-4">
                        3
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Track Progress</h4>
                    <p class="text-gray-600">
                        View summaries and analyze your spending
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mx-auto mb-4">
                        4
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Make Changes</h4>
                    <p class="text-gray-600">
                        Adjust your budget and reach your goals
                    </p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 py-16">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h3 class="text-4xl font-bold text-white mb-6">
                    Ready to Take Control?
                </h3>
                <p class="text-xl text-blue-100 mb-8">
                    Start tracking your finances today. It's free and takes less than a minute to get started.
                </p>
                @guest
                    <a href="{{ route('register') }}" class="bg-white text-blue-600 hover:bg-blue-50 px-10 py-4 rounded-lg font-bold text-lg inline-block">
                        Create Your Account Now
                    </a>
                @else
                    <a href="{{ route('transactions.index') }}" class="bg-white text-blue-600 hover:bg-blue-50 px-10 py-4 rounded-lg font-bold text-lg inline-block">
                        Go to Dashboard
                    </a>
                @endguest
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-300 py-8">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <p>&copy; {{ now()->year }} Finance Tracker. All rights reserved.</p>
                <p class="text-sm mt-2">Manage your money wisely. Track. Analyze. Succeed.</p>
            </div>
        </footer>
    </main>
</body>
</html>
