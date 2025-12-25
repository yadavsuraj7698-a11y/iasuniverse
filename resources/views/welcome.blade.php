<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IAS - International Awareness for the Sun</title>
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
<div class="bg-gradient-to-r from-primary to-secondary text-white py-2 text-center relative">
<p class="text-sm font-medium">🎉 <strong>LAUNCHING TODAY!</strong> Experience the complete IAS journey with our new dedicated pages - Endless Hawan, Surya Sena, Blog & More!</p>
<button class="absolute right-4 top-1/2 transform -translate-y-1/2 w-6 h-6 flex items-center justify-center hover:bg-white/20 rounded-full" id="close-banner">
<i class="ri-close-line text-sm"></i>
</button>
</div>
<header class="bg-white shadow-sm fixed w-full top-12 z-50 transition-all duration-300" id="main-header">
<nav class="flex items-center justify-between px-6 py-4 max-w-7xl mx-auto">
<div class="flex items-center space-x-2">
<div class="w-10 h-10 flex items-center justify-center bg-primary rounded-full">
<i class="ri-sun-line text-white text-xl"></i>
</div>
<span class="text-2xl font-pacifico text-primary">IAS</span>
</div>
<div class="hidden md:flex items-center space-x-8">
<a href="#about" class="text-gray-700 hover:text-primary transition-colors">About</a>
<a href="#initiatives" class="text-gray-700 hover:text-primary transition-colors">Initiatives</a>
<a href="#hawan" class="text-gray-700 hover:text-primary transition-colors">Endless Hawan</a>
<a href="#surya-sena" class="text-gray-700 hover:text-primary transition-colors">Surya Sena</a>
<a href="#blog" class="text-gray-700 hover:text-primary transition-colors">Blog</a>
<a href="#faq" class="text-gray-700 hover:text-primary transition-colors">FAQ</a>
<a href="#contact" class="text-gray-700 hover:text-primary transition-colors">Contact</a>
</div>
<button class="bg-primary text-white px-6 py-2 !rounded-button hover:bg-orange-600 transition-colors whitespace-nowrap">
Join Movement
</button>
</nav>
</header>
<main class="pt-32" id="main-content">
<section class="relative min-h-screen flex items-center" style="background-image: url('https://readdy.ai/api/search-image?query=Sacred%20ancient%20land%20with%20three%20mystical%20trees%20Baragad%20Peepal%20and%20Bared%20growing%20together%20in%20golden%20sunlight%2C%20spiritual%20atmosphere%20with%20soft%20morning%20light%20filtering%20through%20leaves%2C%20peaceful%20meditation%20ground%20with%20traditional%20fire%20ceremony%20setup%2C%20warm%20orange%20and%20golden%20tones%2C%20serene%20landscape%20background%2C%20high%20contrast%20lighting%2C%20cinematic%20composition&width=1920&height=1080&seq=hero001&orientation=landscape'); background-size: cover; background-position: center;">
<div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
<div class="relative w-full max-w-7xl mx-auto px-6">
<div class="max-w-2xl">
<h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
Awaken the Sun Within
</h1>
<p class="text-xl text-white/90 mb-4 font-medium">
Discipline • Awareness • Truth
</p>
<p class="text-lg text-white/80 mb-8 leading-relaxed">
IAS is not about rituals alone. It is about awareness of life, discipline, responsibility, and the truth that guides society. Learn from the Sun's eternal wisdom and bring its values into your daily lifestyle.
</p>
<div class="flex flex-col sm:flex-row gap-4">
<a href="{{ route('ribigen') }}" class="bg-primary text-white px-8 py-4 !rounded-button hover:bg-orange-600 transition-colors whitespace-nowrap font-semibold text-center">
Ribigen
</a>
<button class="border-2 border-white text-white px-8 py-4 !rounded-button hover:bg-white hover:text-gray-900 transition-colors whitespace-nowrap font-semibold">
Visit Sacred Land
</button>
</div>
</div>
</div>
</section>
<section id="about" class="py-20 bg-gray-50">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-6">Learning from the Sun</h2>
<p class="text-xl text-gray-600 max-w-3xl mx-auto">
The Sun teaches us discipline by rising every day without fail, equality by giving light to everyone, and selfless giving by never expecting anything in return.
</p>
</div>
<div class="grid md:grid-cols-3 gap-8">
<div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
<div class="w-16 h-16 flex items-center justify-center bg-primary/10 rounded-xl mb-6">
<i class="ri-sun-line text-primary text-2xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Daily Discipline</h3>
<p class="text-gray-600 leading-relaxed">
Like the Sun that rises every day without fail, we learn the importance of consistency, commitment, and unwavering dedication to our purpose and responsibilities.
</p>
</div>
<div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
<div class="w-16 h-16 flex items-center justify-center bg-primary/10 rounded-xl mb-6">
<i class="ri-global-line text-primary text-2xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Universal Equality</h3>
<p class="text-gray-600 leading-relaxed">
The Sun gives light to everyone equally, teaching us to treat all beings with fairness, respect, and unconditional love regardless of their background or status.
</p>
</div>
<div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
<div class="w-16 h-16 flex items-center justify-center bg-primary/10 rounded-xl mb-6">
<i class="ri-heart-line text-primary text-2xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Selfless Service</h3>
<p class="text-gray-600 leading-relaxed">
The Sun gives endlessly without expecting anything in return, inspiring us to serve others selflessly and contribute to the greater good of humanity.
</p>
</div>
</div>
</div>
</section>
<section id="hawan" class="py-20 bg-white">
<div class="max-w-7xl mx-auto px-6">
<div class="grid lg:grid-cols-2 gap-12 items-center">
<div>
<h2 class="text-4xl font-bold text-gray-900 mb-6">The Endless Surya Hawan</h2>
<p class="text-lg text-gray-600 mb-6 leading-relaxed">
A sacred fire ceremony that will continue for generations, symbolizing consistency, commitment, and collective responsibility. This is not just a ritual—it's a living symbol of eternal devotion and cultural preservation.
</p>
<div class="space-y-4 mb-8">
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-check-line text-white text-sm"></i>
</div>
<p class="text-gray-700">Continuous spiritual energy for generations to come</p>
</div>
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-check-line text-white text-sm"></i>
</div>
<p class="text-gray-700">Center for Vedic education and Gurukul-style learning</p>
</div>
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-check-line text-white text-sm"></i>
</div>
<p class="text-gray-700">International spiritual tourism destination</p>
</div>
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-check-line text-white text-sm"></i>
</div>
<p class="text-gray-700">Cultural root reconnection and preservation</p>
</div>
</div>
<button class="bg-primary text-white px-8 py-3 !rounded-button hover:bg-orange-600 transition-colors whitespace-nowrap font-semibold">
Support the Endless Hawan
</button>
</div>
<div class="relative">
<img src="https://readdy.ai/api/search-image?query=Sacred%20fire%20ceremony%20hawan%20with%20continuous%20flames%20burning%20in%20traditional%20copper%20vessel%2C%20priests%20in%20white%20robes%20maintaining%20eternal%20fire%2C%20spiritual%20atmosphere%20with%20incense%20smoke%20rising%2C%20golden%20hour%20lighting%2C%20ancient%20ritual%20setup%20with%20flowers%20and%20offerings%2C%20peaceful%20meditation%20environment%2C%20warm%20orange%20glow&width=600&height=400&seq=hawan001&orientation=landscape" alt="Endless Surya Hawan" class="rounded-2xl shadow-2xl w-full h-96 object-cover object-top">
<div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-lg">
<div class="text-center">
<div class="text-2xl font-bold text-primary">∞</div>
<div class="text-sm text-gray-600 font-medium">Endless</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="py-20 bg-gradient-to-br from-orange-50 to-red-50">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-6">Sacred Land of Three Trees</h2>
<p class="text-xl text-gray-600 max-w-3xl mx-auto">
A rare and sacred natural phenomenon where Baragad, Peepal, and Bared trees grow together in one place—highly auspicious in Sanatan Dharma and chosen specifically for the Endless Hawan.
</p>
</div>
<div class="grid md:grid-cols-3 gap-8">
<div class="text-center">
<img src="https://readdy.ai/api/search-image?query=Ancient%20Baragad%20banyan%20tree%20with%20massive%20spreading%20branches%20and%20aerial%20roots%2C%20sacred%20Hindu%20tree%20with%20spiritual%20significance%2C%20golden%20sunlight%20filtering%20through%20dense%20canopy%2C%20peaceful%20meditation%20spot%2C%20traditional%20Indian%20landscape%2C%20warm%20natural%20lighting%2C%20serene%20atmosphere&width=400&height=300&seq=tree001&orientation=landscape" alt="Baragad Tree" class="w-full h-48 object-cover object-top rounded-xl mb-4">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Baragad Tree</h3>
<p class="text-gray-600">Symbol of eternal life and wisdom, representing the continuity of knowledge and spiritual growth.</p>
</div>
<div class="text-center">
<img src="https://readdy.ai/api/search-image?query=Sacred%20Peepal%20tree%20with%20heart-shaped%20leaves%20rustling%20in%20gentle%20breeze%2C%20holy%20Bodhi%20tree%20revered%20in%20Hindu%20tradition%2C%20spiritual%20meditation%20tree%20with%20golden%20morning%20light%2C%20peaceful%20ashram%20environment%2C%20traditional%20Indian%20sacred%20grove%20setting&width=400&height=300&seq=tree002&orientation=landscape" alt="Peepal Tree" class="w-full h-48 object-cover object-top rounded-xl mb-4">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Peepal Tree</h3>
<p class="text-gray-600">Sacred to Lord Vishnu, representing enlightenment, spiritual awakening, and the cycle of life.</p>
</div>
<div class="text-center">
<img src="https://readdy.ai/api/search-image?query=Bared%20tree%20with%20distinctive%20bark%20and%20branches%20in%20sacred%20grove%20setting%2C%20traditional%20Indian%20medicinal%20tree%20with%20spiritual%20significance%2C%20natural%20forest%20environment%20with%20dappled%20sunlight%2C%20peaceful%20ashram%20landscape%2C%20ancient%20tree%20wisdom&width=400&height=300&seq=tree003&orientation=landscape" alt="Bared Tree" class="w-full h-48 object-cover object-top rounded-xl mb-4">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Bared Tree</h3>
<p class="text-gray-600">Known for healing properties and spiritual protection, completing the sacred trinity of divine trees.</p>
</div>
</div>
<div class="text-center mt-12">
<div class="bg-white p-8 rounded-2xl shadow-lg inline-block">
<p class="text-lg text-gray-700 font-medium mb-2">Why Hawan Over Temple?</p>
<p class="text-gray-600 max-w-2xl">
A temple serves devotion, but the Endless Hawan serves devotion, learning, culture, and future generations together. It represents a deeper, more meaningful vision for spiritual and cultural development.
</p>
</div>
</div>
</div>
</section>
<section id="initiatives" class="py-20 bg-white">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-6">Our Initiatives</h2>
<p class="text-xl text-gray-600 max-w-3xl mx-auto">
Through various programs and activities, IAS spreads awareness, preserves culture, and builds a conscious, united society.
</p>
</div>
<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
<div class="bg-gray-50 p-6 rounded-xl hover:shadow-lg transition-shadow">
<div class="w-12 h-12 flex items-center justify-center bg-primary/10 rounded-lg mb-4">
<i class="ri-fire-line text-primary text-xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-3">7-Day Yagyas</h3>
<p class="text-gray-600 text-sm">
Mobile spiritual healing events spreading unity, purity, and traditional wisdom across different locations.
</p>
</div>
<div class="bg-gray-50 p-6 rounded-xl hover:shadow-lg transition-shadow">
<div class="w-12 h-12 flex items-center justify-center bg-primary/10 rounded-lg mb-4">
<i class="ri-book-open-line text-primary text-xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-3">Vedic Education</h3>
<p class="text-gray-600 text-sm">
Reviving Gurukul-style education system to reconnect people with ancient wisdom and cultural roots.
</p>
</div>
<div class="bg-gray-50 p-6 rounded-xl hover:shadow-lg transition-shadow">
<div class="w-12 h-12 flex items-center justify-center bg-primary/10 rounded-lg mb-4">
<i class="ri-earth-line text-primary text-xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-3">Spiritual Tourism</h3>
<p class="text-gray-600 text-sm">
Developing the sacred land as a center for national and international spiritual tourism and cultural exchange.
</p>
</div>
<div class="bg-gray-50 p-6 rounded-xl hover:shadow-lg transition-shadow">
<div class="w-12 h-12 flex items-center justify-center bg-primary/10 rounded-lg mb-4">
<i class="ri-community-line text-primary text-xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-3">Cultural Revival</h3>
<p class="text-gray-600 text-sm">
Preserving and promoting traditional practices, values, and wisdom for future generations.
</p>
</div>
</div>
</div>
</section>
<section id="surya-sena" class="py-20 bg-gradient-to-br from-red-50 to-orange-50">
<div class="max-w-7xl mx-auto px-6">
<div class="grid lg:grid-cols-2 gap-12 items-center">
<div>
<img src="https://readdy.ai/api/search-image?query=Disciplined%20group%20of%20people%20in%20white%20traditional%20Indian%20attire%20practicing%20martial%20arts%20and%20meditation%20at%20sunrise%2C%20peaceful%20warriors%20training%20in%20spiritual%20discipline%2C%20fitness%20and%20awareness%20activities%2C%20golden%20morning%20light%2C%20serene%20ashram%20environment%2C%20unity%20and%20strength%2C%20traditional%20Indian%20setting&width=600&height=400&seq=sena001&orientation=landscape" alt="Surya Sena" class="rounded-2xl shadow-2xl w-full h-96 object-cover object-top">
</div>
<div>
<h2 class="text-4xl font-bold text-gray-900 mb-6">Surya Sena</h2>
<p class="text-lg text-gray-600 mb-6 leading-relaxed">
A disciplined and courageous group standing for truth and righteousness. Surya Sena is not about power or force—it's about responsibility, creating trust, safety, and confidence in society.
</p>
<div class="grid sm:grid-cols-2 gap-4 mb-8">
<div class="flex items-center space-x-3">
<div class="w-8 h-8 flex items-center justify-center bg-secondary rounded-full">
<i class="ri-shield-check-line text-white text-sm"></i>
</div>
<span class="text-gray-700 font-medium">Discipline & Fitness</span>
</div>
<div class="flex items-center space-x-3">
<div class="w-8 h-8 flex items-center justify-center bg-secondary rounded-full">
<i class="ri-eye-line text-white text-sm"></i>
</div>
<span class="text-gray-700 font-medium">Awareness & Truth</span>
</div>
<div class="flex items-center space-x-3">
<div class="w-8 h-8 flex items-center justify-center bg-secondary rounded-full">
<i class="ri-hand-heart-line text-white text-sm"></i>
</div>
<span class="text-gray-700 font-medium">Service & Protection</span>
</div>
<div class="flex items-center space-x-3">
<div class="w-8 h-8 flex items-center justify-center bg-secondary rounded-full">
<i class="ri-team-line text-white text-sm"></i>
</div>
<span class="text-gray-700 font-medium">Unity & Courage</span>
</div>
</div>
<button class="bg-secondary text-white px-8 py-3 !rounded-button hover:bg-red-700 transition-colors whitespace-nowrap font-semibold">
Learn About Surya Sena
</button>
</div>
</div>
</div>
</section>
<section class="py-20 bg-gray-900 text-white">
<div class="max-w-7xl mx-auto px-6 text-center">
<h2 class="text-4xl font-bold mb-6">Our Mission</h2>
<p class="text-2xl font-light mb-8 max-w-4xl mx-auto leading-relaxed">
"Awakening the Sun within every human being—the Sun of discipline, courage, awareness, selflessness, and truth."
</p>
<p class="text-lg text-gray-300 mb-12 max-w-3xl mx-auto">
IAS is a movement that goes beyond worship and focuses on lifestyle, responsibility, and action. Through awareness, culture, and discipline, we aim to build a society that is conscious, united, and strong—today and for generations to come.
</p>
<div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
<div class="text-center">
<div class="text-3xl font-bold text-primary mb-2">1000+</div>
<div class="text-gray-300">Lives Transformed</div>
</div>
<div class="text-center">
<div class="text-3xl font-bold text-primary mb-2">50+</div>
<div class="text-gray-300">Yagyas Conducted</div>
</div>
<div class="text-center">
<div class="text-3xl font-bold text-primary mb-2">∞</div>
<div class="text-gray-300">Endless Commitment</div>
</div>
</div>
</div>
</section>
<section class="py-20 bg-gradient-to-br from-orange-50 to-white">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-6">Meet Our Founder</h2>
<p class="text-xl text-gray-600 max-w-3xl mx-auto">
The visionary behind International Awareness for the Sun who dedicated his life to awakening consciousness and preserving ancient wisdom.
</p>
</div>
<div class="grid lg:grid-cols-2 gap-12 items-center">
<div class="order-2 lg:order-1">
<h3 class="text-3xl font-bold text-gray-900 mb-6">Acharya Surya Prakash</h3>
<p class="text-lg text-gray-600 mb-6 leading-relaxed">
A spiritual leader, philosopher, and social reformer who recognized that true transformation comes not from rituals alone, but from living the principles of discipline, awareness, and truth that the Sun teaches us daily.
</p>
<div class="space-y-4 mb-8">
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-graduation-cap-line text-white text-sm"></i>
</div>
<div>
<p class="font-semibold text-gray-900">25+ Years of Spiritual Teaching</p>
<p class="text-gray-600 text-sm">Dedicated to reviving Gurukul education and Vedic wisdom</p>
</div>
</div>
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-community-line text-white text-sm"></i>
</div>
<div>
<p class="font-semibold text-gray-900">Social Impact Leader</p>
<p class="text-gray-600 text-sm">Transformed thousands of lives through conscious living</p>
</div>
</div>
<div class="flex items-start space-x-3">
<div class="w-6 h-6 flex items-center justify-center bg-primary rounded-full flex-shrink-0 mt-1">
<i class="ri-fire-line text-white text-sm"></i>
</div>
<div>
<p class="font-semibold text-gray-900">Endless Hawan Visionary</p>
<p class="text-gray-600 text-sm">Conceived the eternal fire ceremony for future generations</p>
</div>
</div>
</div>
<blockquote class="border-l-4 border-primary pl-6 text-lg text-gray-700 italic">
"The Sun within us is not just light—it is discipline, courage, awareness, and truth. When we awaken this Sun, we transform not just ourselves, but the entire world around us."
</blockquote>
</div>
<div class="order-1 lg:order-2">
<img src="https://readdy.ai/api/search-image?query=Wise%20spiritual%20leader%20in%20traditional%20white%20Indian%20attire%20sitting%20in%20meditation%20pose%2C%20serene%20expression%20with%20gentle%20smile%2C%20sacred%20fire%20in%20background%2C%20golden%20sunrise%20lighting%2C%20peaceful%20ashram%20setting%2C%20spiritual%20guru%20with%20deep%20wisdom%20in%20eyes%2C%20traditional%20tilaka%20on%20forehead%2C%20calm%20and%20compassionate%20presence&width=500&height=600&seq=founder001&orientation=portrait" alt="Acharya Surya Prakash" class="rounded-2xl shadow-2xl w-full h-96 lg:h-[500px] object-cover object-top">
</div>
</div>
</div>
</section>
<section id="blog" class="py-20 bg-white">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-6">Wisdom & Insights</h2>
<p class="text-xl text-gray-600 max-w-3xl mx-auto">
Explore articles on spiritual awareness, cultural wisdom, and conscious living from our community of practitioners.
</p>
</div>
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
<article class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
<img src="https://readdy.ai/api/search-image?query=Beautiful%20sunrise%20over%20sacred%20Indian%20temple%20with%20golden%20light%20rays%2C%20spiritual%20morning%20meditation%20scene%2C%20peaceful%20landscape%20with%20traditional%20architecture%2C%20warm%20orange%20and%20golden%20tones%2C%20serene%20atmosphere%2C%20inspirational%20spiritual%20setting&width=400&height=250&seq=blog001&orientation=landscape" alt="Daily Discipline" class="w-full h-48 object-cover object-top">
<div class="p-6">
<div class="flex items-center space-x-2 mb-3">
<span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-medium">Spiritual Growth</span>
<span class="text-gray-500 text-sm">Dec 20, 2024</span>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">The Power of Daily Discipline</h3>
<p class="text-gray-600 mb-4 leading-relaxed">
Learn how the Sun's unwavering discipline can transform your daily routine and bring consistency to your spiritual practice.
</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read More →
</button>
</div>
</article>
<article class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
<img src="https://readdy.ai/api/search-image?query=Ancient%20Indian%20Gurukul%20education%20system%20with%20students%20learning%20under%20sacred%20trees%2C%20traditional%20learning%20environment%2C%20teacher%20instructing%20young%20disciples%2C%20peaceful%20outdoor%20classroom%20setting%2C%20cultural%20heritage%20scene%2C%20warm%20natural%20lighting&width=400&height=250&seq=blog002&orientation=landscape" alt="Gurukul Education" class="w-full h-48 object-cover object-top">
<div class="p-6">
<div class="flex items-center space-x-2 mb-3">
<span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-sm font-medium">Education</span>
<span class="text-gray-500 text-sm">Dec 15, 2024</span>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Reviving Gurukul Wisdom</h3>
<p class="text-gray-600 mb-4 leading-relaxed">
Discover how ancient Indian education system can provide holistic learning for modern challenges and character development.
</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read More →
</button>
</div>
</article>
<article class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
<img src="https://readdy.ai/api/search-image?query=Group%20of%20people%20in%20white%20clothes%20doing%20seva%20community%20service%2C%20helping%20others%20with%20compassion%2C%20spiritual%20volunteers%20working%20together%2C%20peaceful%20service%20activities%2C%20unity%20and%20helping%20hands%2C%20warm%20lighting%2C%20inspirational%20community%20scene&width=400&height=250&seq=blog003&orientation=landscape" alt="Selfless Service" class="w-full h-48 object-cover object-top">
<div class="p-6">
<div class="flex items-center space-x-2 mb-3">
<span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-medium">Service</span>
<span class="text-gray-500 text-sm">Dec 10, 2024</span>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Selfless Service in Action</h3>
<p class="text-gray-600 mb-4 leading-relaxed">
Understanding how the Sun's selfless giving inspires us to serve humanity without expecting anything in return.
</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read More →
</button>
</div>
</article>
<article class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
<img src="https://readdy.ai/api/search-image?query=Sacred%20fire%20hawan%20ceremony%20with%20devotees%20gathered%20around%2C%20spiritual%20ritual%20with%20incense%20and%20offerings%2C%20traditional%20Indian%20religious%20ceremony%2C%20peaceful%20community%20gathering%2C%20golden%20flames%20and%20smoke%2C%20cultural%20preservation%20scene&width=400&height=250&seq=blog004&orientation=landscape" alt="Hawan Significance" class="w-full h-48 object-cover object-top">
<div class="p-6">
<div class="flex items-center space-x-2 mb-3">
<span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-sm font-medium">Rituals</span>
<span class="text-gray-500 text-sm">Dec 5, 2024</span>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Understanding Hawan Rituals</h3>
<p class="text-gray-600 mb-4 leading-relaxed">
Explore the deeper meaning behind fire ceremonies and how they connect us to cosmic energies and purification.
</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read More →
</button>
</div>
</article>
<article class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
<img src="https://readdy.ai/api/search-image?query=Strong%20disciplined%20group%20practicing%20martial%20arts%20at%20dawn%2C%20Surya%20Sena%20warriors%20training%20in%20peaceful%20environment%2C%20fitness%20and%20spiritual%20discipline%20combined%2C%20golden%20sunrise%20background%2C%20unity%20and%20strength%2C%20traditional%20Indian%20setting&width=400&height=250&seq=blog005&orientation=landscape" alt="Surya Sena" class="w-full h-48 object-cover object-top">
<div class="p-6">
<div class="flex items-center space-x-2 mb-3">
<span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-medium">Leadership</span>
<span class="text-gray-500 text-sm">Nov 30, 2024</span>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Building Conscious Leaders</h3>
<p class="text-gray-600 mb-4 leading-relaxed">
How Surya Sena develops responsible individuals who stand for truth and create positive change in society.
</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read More →
</button>
</div>
</article>
<article class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
<img src="https://readdy.ai/api/search-image?query=Three%20sacred%20trees%20Baragad%20Peepal%20and%20Bared%20growing%20together%20in%20mystical%20forest%2C%20rare%20natural%20phenomenon%2C%20spiritual%20significance%20of%20united%20trees%2C%20golden%20light%20filtering%20through%20leaves%2C%20peaceful%20meditation%20ground%2C%20ancient%20wisdom%20setting&width=400&height=250&seq=blog006&orientation=landscape" alt="Sacred Trees" class="w-full h-48 object-cover object-top">
<div class="p-6">
<div class="flex items-center space-x-2 mb-3">
<span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-sm font-medium">Nature</span>
<span class="text-gray-500 text-sm">Nov 25, 2024</span>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-3">Sacred Tree Wisdom</h3>
<p class="text-gray-600 mb-4 leading-relaxed">
The spiritual significance of the three trees growing together and what they teach us about unity and divine presence.
</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read More →
</button>
</div>
</article>
</div>
<div class="text-center mt-12">
<button class="bg-primary text-white px-8 py-3 !rounded-button hover:bg-orange-600 transition-colors whitespace-nowrap font-semibold">
View All Articles
</button>
</div>
</div>
</section>
<section id="faq" class="py-20 bg-gray-50">
<div class="max-w-4xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h2>
<p class="text-xl text-gray-600">
Common questions about IAS, our mission, and how you can be part of this spiritual movement.
</p>
</div>
<div class="space-y-6">
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="1">
<h3 class="text-lg font-semibold text-gray-900">What is IAS and what does it stand for?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="1">
<p class="text-gray-600 leading-relaxed">
IAS stands for International Awareness for the Sun. We are a spiritual movement focused on awakening consciousness, discipline, and truth in individuals. We're not just about rituals—we're about learning from the Sun's eternal wisdom and applying its principles of discipline, equality, and selfless service to our daily lives.
</p>
</div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="2">
<h3 class="text-lg font-semibold text-gray-900">What makes the Endless Surya Hawan special?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="2">
<p class="text-gray-600 leading-relaxed">
The Endless Surya Hawan is a continuous fire ceremony that will burn for generations, symbolizing consistency and commitment. Located on sacred land where three holy trees (Baragad, Peepal, and Bared) grow together, it serves not just as a ritual but as a center for Vedic education, cultural preservation, and spiritual tourism. We chose this over building a temple because it serves devotion, learning, culture, and future generations simultaneously.
</p>
</div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="3">
<h3 class="text-lg font-semibold text-gray-900">What is Surya Sena and how can I join?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="3">
<p class="text-gray-600 leading-relaxed">
Surya Sena is a disciplined group of individuals who stand for truth and righteousness. It's not about power or force—it's about responsibility, service, and protection. Members focus on physical fitness, mental discipline, spiritual awareness, and community service. To join, you need commitment to these values and willingness to serve society with courage and integrity.
</p>
</div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="4">
<h3 class="text-lg font-semibold text-gray-900">How can I participate in the 7-Day Yagyas?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="4">
<p class="text-gray-600 leading-relaxed">
Our 7-Day Yagyas are conducted at various locations to spread spiritual healing and unity. These events include fire ceremonies, Vedic teachings, meditation sessions, and community service. You can participate by attending the ceremonies, volunteering in organization, or supporting with resources. Check our events calendar or contact us to know about upcoming Yagyas in your area.
</p>
</div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="5">
<h3 class="text-lg font-semibold text-gray-900">Is IAS associated with any particular religion?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="5">
<p class="text-gray-600 leading-relaxed">
While IAS draws from the rich wisdom of Sanatan Dharma and Vedic traditions, our focus is on universal principles that the Sun teaches—discipline, equality, and selfless service. These values transcend religious boundaries and can be embraced by anyone seeking conscious living, spiritual growth, and social responsibility.
</p>
</div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="6">
<h3 class="text-lg font-semibold text-gray-900">How can I visit the sacred land?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="6">
<p class="text-gray-600 leading-relaxed">
The sacred land is being developed as a spiritual tourism center. Visitors can experience the Endless Hawan, learn about Vedic wisdom, participate in meditation sessions, and witness the rare phenomenon of three sacred trees growing together. Contact us to plan your visit and learn about accommodation, guided tours, and spiritual programs available.
</p>
</div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm">
<button class="flex items-center justify-between w-full text-left faq-question" data-faq="7">
<h3 class="text-lg font-semibold text-gray-900">How is IAS different from other spiritual organizations?</h3>
<div class="w-8 h-8 flex items-center justify-center">
<i class="ri-add-line text-primary text-xl faq-icon"></i>
</div>
</button>
<div class="faq-answer mt-4 hidden" data-faq="7">
<p class="text-gray-600 leading-relaxed">
IAS goes beyond traditional worship and rituals. We focus on practical application of spiritual principles in daily life, lifestyle transformation, and building conscious communities. Our initiatives include education revival, cultural preservation, social responsibility, and creating sustainable spiritual practices that benefit current and future generations.
</p>
</div>
</div>
</div>
</div>
</section>
<section class="py-20 bg-gradient-to-br from-primary/5 to-secondary/5">
<div class="max-w-6xl mx-auto px-6">
<div class="text-center mb-16">
<div class="inline-block bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-4">
🚀 LAUNCHED TODAY
</div>
<h2 class="text-4xl font-bold text-gray-900 mb-6">Explore Our Dedicated Pages</h2>
<p class="text-xl text-gray-600 mb-12">
Each initiative now has its own comprehensive page with detailed information, resources, and engagement opportunities.
</p>
</div>
<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
<div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
<div class="w-16 h-16 flex items-center justify-center bg-primary/10 rounded-xl mb-4">
<i class="ri-fire-line text-primary text-2xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-2">Endless Hawan</h3>
<p class="text-gray-600 text-sm mb-4">Complete details about the eternal fire ceremony, visiting information, and spiritual significance.</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Visit Page →
</button>
</div>
<div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
<div class="w-16 h-16 flex items-center justify-center bg-secondary/10 rounded-xl mb-4">
<i class="ri-shield-check-line text-secondary text-2xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-2">Surya Sena</h3>
<p class="text-gray-600 text-sm mb-4">Learn about joining our disciplined community, training programs, and service opportunities.</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Join Now →
</button>
</div>
<div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
<div class="w-16 h-16 flex items-center justify-center bg-primary/10 rounded-xl mb-4">
<i class="ri-article-line text-primary text-2xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-2">Wisdom Blog</h3>
<p class="text-gray-600 text-sm mb-4">Daily insights, spiritual teachings, and practical guidance for conscious living.</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
Read Articles →
</button>
</div>
<div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
<div class="w-16 h-16 flex items-center justify-center bg-secondary/10 rounded-xl mb-4">
<i class="ri-calendar-event-line text-secondary text-2xl"></i>
</div>
<h3 class="text-lg font-semibold text-gray-900 mb-2">7-Day Yagyas</h3>
<p class="text-gray-600 text-sm mb-4">Upcoming events, registration details, and participation guidelines for spiritual ceremonies.</p>
<button class="text-primary font-medium hover:text-orange-600 transition-colors whitespace-nowrap">
View Events →
</button>
</div>
</div>
<div class="text-center">
<h3 class="text-2xl font-bold text-gray-900 mb-6">Start Your Spiritual Journey Today</h3>
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto">
<button class="bg-primary text-white px-6 py-4 !rounded-button hover:bg-orange-600 transition-colors whitespace-nowrap font-semibold">
Join the Movement
</button>
<button class="border-2 border-primary text-primary px-6 py-4 !rounded-button hover:bg-primary hover:text-white transition-colors whitespace-nowrap font-semibold">
Visit Sacred Land
</button>
<button class="border-2 border-secondary text-secondary px-6 py-4 !rounded-button hover:bg-secondary hover:text-white transition-colors whitespace-nowrap font-semibold">
Join Surya Sena
</button>
<button class="bg-gray-900 text-white px-6 py-4 !rounded-button hover:bg-gray-800 transition-colors whitespace-nowrap font-semibold">
Participate in Yagyas
</button>
</div>
</div>
</div>
</section>
</main>
<footer id="contact" class="bg-gray-900 text-white py-16">
<div class="max-w-7xl mx-auto px-6">
<div class="grid md:grid-cols-4 gap-8">
<div class="md:col-span-2">
<div class="flex items-center space-x-2 mb-6">
<div class="w-10 h-10 flex items-center justify-center bg-primary rounded-full">
<i class="ri-sun-line text-white text-xl"></i>
</div>
<span class="text-2xl font-pacifico text-primary">IAS</span>
</div>
<p class="text-gray-300 mb-6 max-w-md">
International Awareness for the Sun - Awakening discipline, awareness, and truth in every human being through the eternal wisdom of the Sun.
</p>
<div class="flex space-x-4">
<div class="w-10 h-10 flex items-center justify-center bg-gray-800 rounded-full hover:bg-primary transition-colors cursor-pointer">
<i class="ri-facebook-fill text-white"></i>
</div>
<div class="w-10 h-10 flex items-center justify-center bg-gray-800 rounded-full hover:bg-primary transition-colors cursor-pointer">
<i class="ri-twitter-fill text-white"></i>
</div>
<div class="w-10 h-10 flex items-center justify-center bg-gray-800 rounded-full hover:bg-primary transition-colors cursor-pointer">
<i class="ri-instagram-fill text-white"></i>
</div>
<div class="w-10 h-10 flex items-center justify-center bg-gray-800 rounded-full hover:bg-primary transition-colors cursor-pointer">
<i class="ri-youtube-fill text-white"></i>
</div>
</div>
</div>
<div>
<h3 class="text-lg font-semibold mb-4">Quick Links</h3>
<div class="space-y-3">
<a href="#about" class="block text-gray-300 hover:text-primary transition-colors">About IAS</a>
<a href="#hawan" class="block text-gray-300 hover:text-primary transition-colors">Endless Hawan</a>
<a href="#surya-sena" class="block text-gray-300 hover:text-primary transition-colors">Surya Sena</a>
<a href="#initiatives" class="block text-gray-300 hover:text-primary transition-colors">Our Initiatives</a>
<a href="#blog" class="block text-gray-300 hover:text-primary transition-colors">Blog</a>
<a href="#faq" class="block text-gray-300 hover:text-primary transition-colors">FAQ</a>
</div>
</div>
<div>
<h3 class="text-lg font-semibold mb-4">Contact Info</h3>
<div class="space-y-3">
<div class="flex items-center space-x-3">
<div class="w-5 h-5 flex items-center justify-center">
<i class="ri-mail-line text-gray-400"></i>
</div>
<span class="text-gray-300">info@ias-sun.org</span>
</div>
<div class="flex items-center space-x-3">
<div class="w-5 h-5 flex items-center justify-center">
<i class="ri-phone-line text-gray-400"></i>
</div>
<span class="text-gray-300">+91 98765 43210</span>
</div>
<div class="flex items-center space-x-3">
<div class="w-5 h-5 flex items-center justify-center">
<i class="ri-map-pin-line text-gray-400"></i>
</div>
<span class="text-gray-300">Sacred Land of Three Trees</span>
</div>
</div>
</div>
</div>
<div class="border-t border-gray-800 mt-12 pt-8 text-center">
<p class="text-gray-400">© 2025 International Awareness for the Sun. All rights reserved.</p>
</div>
</div>
</footer>
<script id="navigation-scroll">
    document.addEventListener('DOMContentLoaded', function() {
    const header = document.querySelector('header');
    window.addEventListener('scroll', function() {
    if (window.scrollY > 100) {
    header.classList.add('bg-white/95', 'backdrop-blur-sm');
    header.classList.remove('bg-white');
    } else {
    header.classList.add('bg-white');
    header.classList.remove('bg-white/95', 'backdrop-blur-sm');
    }
    });
    });
</script>
<script id="smooth-scroll">
    document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
    link.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
    target.scrollIntoView({
    behavior: 'smooth',
    block: 'start'
    });
    }
    });
    });
    });
</script>
<script id="faq-toggle">
    document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
    question.addEventListener('click', function() {
    const faqId = this.getAttribute('data-faq');
    const answer = document.querySelector(`.faq-answer[data-faq="${faqId}"]`);
    const icon = this.querySelector('.faq-icon');
    if (answer.classList.contains('hidden')) {
    answer.classList.remove('hidden');
    icon.classList.remove('ri-add-line');
    icon.classList.add('ri-subtract-line');
    } else {
    answer.classList.add('hidden');
    icon.classList.remove('ri-subtract-line');
    icon.classList.add('ri-add-line');
    }
    });
    });
    });
</script>

<script id="launch-banner">
    document.addEventListener('DOMContentLoaded', function() {
    const closeBanner = document.getElementById('close-banner');
    const mainHeader = document.getElementById('main-header');
    const mainContent = document.getElementById('main-content');
    const banner = closeBanner.parentElement;

    closeBanner.addEventListener('click', function() {
    banner.style.display = 'none';
    mainHeader.style.top = '0';
    mainContent.style.paddingTop = '5rem';
    });

    setTimeout(function() {
    if (banner.style.display !== 'none') {
    banner.style.display = 'none';
    mainHeader.style.top = '0';
    mainContent.style.paddingTop = '5rem';
    }
    }, 10000);
    });
</script>
</body>
</html>