<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ribigen - IAS Universe</title>
<script src="https://cdn.tailwindcss.com/3.4.16"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
<script>
tailwind.config = {
theme: {
extend: {
colors: {
primary: '#F97316',
secondary: '#DC2626'
},
borderRadius: {
'none': '0px',
'sm': '4px',
DEFAULT: '8px',
'md': '12px',
'lg': '16px',
'xl': '20px',
'2xl': '24px',
'3xl': '32px',
'full': '9999px',
'button': '8px'
},
fontFamily: {
'pacifico': ['Pacifico', 'serif'],
'inter': ['Inter', 'sans-serif']
}
}
}
}
</script>
<style>
:where([class^="ri-"])::before {
content: "\f3c2";
}
body {
font-family: 'Inter', sans-serif;
}
</style>
</head>
<body class="bg-white">
<header class="bg-white shadow-sm fixed w-full top-0 z-50">
<nav class="flex items-center justify-between px-6 py-4 max-w-7xl mx-auto">
<div class="flex items-center space-x-2">
<div class="w-10 h-10 flex items-center justify-center bg-primary rounded-full">
<i class="ri-sun-line text-white text-xl"></i>
</div>
<span class="text-2xl font-pacifico text-primary">IAS</span>
</div>
<a href="{{ route('welcome') }}" class="text-gray-700 hover:text-primary transition-colors">
<i class="ri-arrow-left-line mr-2"></i>Back to Home
</a>
</nav>
</header>
<main class="pt-24 min-h-screen">
<section class="py-20 bg-gradient-to-br from-primary/5 to-secondary/5">
<div class="max-w-4xl mx-auto px-6">
<div class="text-center mb-12">
<h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
Welcome to Ribigen
</h1>
<p class="text-xl text-gray-600 leading-relaxed">
You have successfully navigated to the Ribigen page. This is your next step in the IAS journey.
</p>
</div>
<div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
<div class="text-center mb-8">
<div class="w-24 h-24 flex items-center justify-center bg-primary/10 rounded-full mx-auto mb-6">
<i class="ri-checkbox-circle-line text-primary text-5xl"></i>
</div>
<h2 class="text-3xl font-bold text-gray-900 mb-4">Successfully Redirected</h2>
<p class="text-lg text-gray-600 mb-8">
You clicked on the Ribigen button and have been properly redirected to this new page. This is not a popup, but a full page navigation.
</p>
</div>
<div class="grid md:grid-cols-2 gap-6 mt-8">
<div class="bg-white rounded-xl shadow-md p-6">
<div class="w-16 h-16 flex items-center justify-center bg-primary/10 rounded-xl mb-4">
<i class="ri-sun-line text-primary text-2xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Spiritual Journey</h3>
<p class="text-gray-600">
Continue your path of discipline, awareness, and truth with IAS.
</p>
</div>
<div class="bg-white rounded-xl shadow-md p-6">
<div class="w-16 h-16 flex items-center justify-center bg-secondary/10 rounded-xl mb-4">
<i class="ri-fire-line text-secondary text-2xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Next Steps</h3>
<p class="text-gray-600">
Explore our initiatives and become part of the movement.
</p>
</div>
</div>
<div class="text-center mt-12">
<a href="{{ route('welcome') }}" class="bg-primary text-white px-8 py-4 !rounded-button hover:bg-orange-600 transition-colors whitespace-nowrap font-semibold inline-block">
Return to Welcome Page
</a>
</div>
</div>
</section>
</main>
<footer class="bg-gray-900 text-white py-12">
<div class="max-w-7xl mx-auto px-6 text-center">
<p class="text-gray-400">© 2025 International Awareness for the Sun. All rights reserved.</p>
</div>
</footer>
</body>
</html>

