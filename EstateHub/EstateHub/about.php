<?php require_once __DIR__.'/includes/header.php'; ?>

<section class="relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-indigo-900 to-purple-900"></div>
  <div class="relative max-w-7xl mx-auto px-4 py-24">
    <div class="text-center space-y-6">
      <h1 class="text-5xl font-extrabold leading-tight">About EstateHub</h1>
      <p class="text-xl text-slate-300 max-w-3xl mx-auto">Your trusted partner in finding the perfect property with innovative technology and personalized service.</p>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16">
  <div class="grid lg:grid-cols-2 gap-12 items-center mb-16">
    <div class="space-y-6">
      <h2 class="text-3xl font-bold">Our Story</h2>
      <p class="text-slate-300 leading-relaxed">
        Founded with a vision to revolutionize the real estate industry, EstateHub combines cutting-edge technology with deep market expertise to deliver exceptional property experiences. We understand that buying or selling a property is one of life's most significant decisions, and we're here to make that journey seamless and rewarding.
      </p>
      <p class="text-slate-300 leading-relaxed">
        Our platform offers a comprehensive suite of services, from property discovery to token-based reservations, ensuring transparency and trust at every step of your real estate journey.
      </p>
    </div>
    <div class="h-64 lg:h-96 relative">
      <div class="absolute -top-5 -left-5 w-32 h-32 rounded-full bg-indigo-600 blur-2xl opacity-30"></div>
      <div class="absolute -bottom-5 -right-5 w-32 h-32 rounded-full bg-fuchsia-600 blur-2xl opacity-30"></div>
      <div class="tilt-card w-full h-full rounded-3xl bg-slate-800/60 border border-slate-700 shadow-2xl flex items-center justify-center">
        <div class="text-6xl opacity-20">🏢</div>
      </div>
    </div>
  </div>

  <div class="grid md:grid-cols-3 gap-8 mb-16">
    <div class="text-center space-y-4">
      <div class="w-16 h-16 mx-auto rounded-full bg-indigo-600/20 flex items-center justify-center">
        <span class="text-2xl">🎯</span>
      </div>
      <h3 class="text-xl font-semibold">Our Mission</h3>
      <p class="text-slate-300">To democratize real estate by providing transparent, technology-driven solutions that empower buyers, sellers, and investors to make informed decisions.</p>
    </div>
    <div class="text-center space-y-4">
      <div class="w-16 h-16 mx-auto rounded-full bg-emerald-600/20 flex items-center justify-center">
        <span class="text-2xl">👁️</span>
      </div>
      <h3 class="text-xl font-semibold">Our Vision</h3>
      <p class="text-slate-300">To become the leading real estate platform that connects people with their dream properties through innovation, trust, and exceptional service.</p>
    </div>
    <div class="text-center space-y-4">
      <div class="w-16 h-16 mx-auto rounded-full bg-fuchsia-600/20 flex items-center justify-center">
        <span class="text-2xl">⭐</span>
      </div>
      <h3 class="text-xl font-semibold">Our Values</h3>
      <p class="text-slate-300">Transparency, integrity, innovation, and customer-centricity guide everything we do. We believe in building lasting relationships based on trust and mutual success.</p>
    </div>
  </div>

  <div class="bg-slate-800/60 rounded-2xl p-8 mb-16">
    <h2 class="text-3xl font-bold mb-8 text-center">Why Choose EstateHub?</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="space-y-3">
        <div class="w-12 h-12 rounded-lg bg-indigo-600/20 flex items-center justify-center">
          <span class="text-xl">🔍</span>
        </div>
        <h4 class="font-semibold">Smart Search</h4>
        <p class="text-sm text-slate-300">Advanced filtering and search capabilities to find your perfect property quickly.</p>
      </div>
      <div class="space-y-3">
        <div class="w-12 h-12 rounded-lg bg-emerald-600/20 flex items-center justify-center">
          <span class="text-xl">🔒</span>
        </div>
        <h4 class="font-semibold">Token System</h4>
        <p class="text-sm text-slate-300">Secure property reservations with our innovative token-based booking system.</p>
      </div>
      <div class="space-y-3">
        <div class="w-12 h-12 rounded-lg bg-fuchsia-600/20 flex items-center justify-center">
          <span class="text-xl">📱</span>
        </div>
        <h4 class="font-semibold">Modern Platform</h4>
        <p class="text-sm text-slate-300">User-friendly interface with immersive visuals and seamless navigation.</p>
      </div>
      <div class="space-y-3">
        <div class="w-12 h-12 rounded-lg bg-purple-600/20 flex items-center justify-center">
          <span class="text-xl">🤝</span>
        </div>
        <h4 class="font-semibold">Expert Support</h4>
        <p class="text-sm text-slate-300">Dedicated support team to guide you through every step of your property journey.</p>
      </div>
    </div>
  </div>

  <div class="text-center space-y-6">
    <h2 class="text-3xl font-bold">Ready to Find Your Dream Property?</h2>
    <p class="text-slate-300 max-w-2xl mx-auto">Join thousands of satisfied customers who have found their perfect homes through EstateHub. Start your property journey today.</p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="/EstateHub/properties.php" class="px-6 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 hover:scale-105 transition">Browse Properties</a>
      <a href="/EstateHub/contact.php" class="px-6 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 hover:scale-105 transition">Contact Us</a>
    </div>
  </div>
</section>

<?php require_once __DIR__.'/includes/footer.php'; ?>