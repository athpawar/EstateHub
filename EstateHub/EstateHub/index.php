<?php require_once __DIR__.'/includes/header.php'; ?>
<section class="relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-indigo-900 to-purple-900"></div>
  <div class="relative max-w-7xl mx-auto px-4 py-24">
    <div class="grid lg:grid-cols-2 gap-10 items-center">
      <div class="space-y-6" data-parallax="0.15">
        <h1 class="text-5xl font-extrabold leading-tight">Find your next home</h1>
        <p class="text-slate-300">Browse curated properties with immersive visuals.</p>
        <div class="bg-slate-800/60 rounded-xl p-4 backdrop-blur">
          <form method="get" action="/EstateHub/properties.php" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <input name="city" placeholder="City" class="px-3 py-2 rounded bg-slate-700" />
            <select name="type" class="px-3 py-2 rounded bg-slate-700">
              <option value="">Type</option>
              <option>flat</option>
              <option>villa</option>
              <option>plot</option>
              <option>apartment</option>
            </select>
            <input name="min" placeholder="Min price" class="px-3 py-2 rounded bg-slate-700" />
            <input name="max" placeholder="Max price" class="px-3 py-2 rounded bg-slate-700" />
            <button class="col-span-full px-4 py-2 rounded bg-indigo-600 hover:scale-110 transition">Search</button>
          </form>
        </div>
      </div>
      <div class="h-72 lg:h-96 relative">
        <div class="absolute -top-10 -left-10 w-64 h-64 rounded-full bg-indigo-600 blur-3xl opacity-30"></div>
        <div class="absolute -bottom-10 -right-10 w-64 h-64 rounded-full bg-fuchsia-600 blur-3xl opacity-30"></div>
        <div class="tilt-card w-full h-full rounded-3xl bg-slate-800/60 border border-slate-700 shadow-2xl overflow-hidden relative">
          <!-- Beautiful villa background image -->
          <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/EstateHub/assets/ladera-villa-ubud.jpg');"></div>
          <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-slate-900/20"></div>
          
          <!-- Property showcase overlay -->
          <div class="absolute inset-0 flex items-end justify-start p-6">
            <div class="text-white space-y-3">
              <div class="space-y-1">
                <div class="text-2xl font-bold">Luxury Villa Collection</div>
                <div class="text-sm opacity-90">Premium • Exclusive • Dream Homes</div>
              </div>
              <!-- Feature badges -->
              <div class="flex gap-2 flex-wrap">
                <span class="px-2 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs">🏊 Pool</span>
                <span class="px-2 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs">🌳 Garden</span>
                <span class="px-2 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs">🚗 Parking</span>
                <span class="px-2 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs">🔒 Security</span>
              </div>
            </div>
          </div>
          
          <!-- Floating elements for visual appeal -->
          <div class="absolute top-4 right-4 w-3 h-3 bg-white/40 rounded-full animate-pulse"></div>
          <div class="absolute top-8 right-12 w-2 h-2 bg-white/30 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
          <div class="absolute top-12 right-8 w-2 h-2 bg-white/50 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
// Get property statistics
$stats = [
    'total' => 100,
    'cities' => 6,
    'customers' => 200
];
?>

<!-- Statistics Section -->
<section class="bg-slate-800/30 py-16">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold mb-4">Why Choose EstateHub?</h2>
      <p class="text-slate-300 max-w-2xl mx-auto">Trusted by thousands of customers across India for finding their dream properties</p>
    </div>
    <div class="grid sm:grid-cols-3 gap-8">
      <div class="text-center space-y-2">
        <div class="text-4xl font-bold text-indigo-400"><?php echo $stats['total']; ?>+</div>
        <div class="text-slate-300">Premium Properties</div>
      </div>
      <div class="text-center space-y-2">
        <div class="text-4xl font-bold text-emerald-400"><?php echo $stats['cities']; ?>+</div>
        <div class="text-slate-300">Cities Covered</div>
      </div>
      <div class="text-center space-y-2">
        <div class="text-4xl font-bold text-fuchsia-400"><?php echo $stats['customers']; ?>+</div>
        <div class="text-slate-300">Happy Customers</div>
      </div>
    </div>
  </div>
</section>



<!-- Customer Reviews Section -->
<section class="bg-slate-800/30 py-20">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center mb-16">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-600/20 text-emerald-400 text-sm font-medium mb-4">
        <span>💬</span>
        <span>CUSTOMER TESTIMONIALS</span>
      </div>
      <h2 class="text-4xl font-bold mb-4">What Our Customers Say</h2>
      <p class="text-slate-300 max-w-2xl mx-auto">Real experiences from satisfied customers who found their dream properties through EstateHub</p>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Review 1 -->
      <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700 hover:border-indigo-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center gap-1 mb-4">
          <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          <span class="text-sm text-slate-400 ml-2">5.0</span>
        </div>
        <p class="text-slate-300 mb-6 leading-relaxed">"EstateHub made finding my dream villa so easy! The token system is brilliant - I could secure the property instantly. The team was professional and the entire process was transparent."</p>
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold">
            RS
          </div>
          <div>
            <div class="font-semibold">Rajesh Sharma</div>
            <div class="text-sm text-slate-400">Villa Owner, Mumbai</div>
          </div>
        </div>
      </div>
      
      <!-- Review 2 -->
      <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700 hover:border-emerald-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center gap-1 mb-4">
          <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          <span class="text-sm text-slate-400 ml-2">5.0</span>
        </div>
        <p class="text-slate-300 mb-6 leading-relaxed">"Amazing experience! I found the perfect 3BHK apartment for my family. The search filters are so detailed and the property photos are stunning. Highly recommend EstateHub!"</p>
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-bold">
            PK
          </div>
          <div>
            <div class="font-semibold">Priya Kapoor</div>
            <div class="text-sm text-slate-400">Apartment Owner, Pune</div>
          </div>
        </div>
      </div>
      
      <!-- Review 3 -->
      <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700 hover:border-fuchsia-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center gap-1 mb-4">
          <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          <span class="text-sm text-slate-400 ml-2">5.0</span>
        </div>
        <p class="text-slate-300 mb-6 leading-relaxed">"Best real estate platform I've used! The customer support is excellent and they helped me throughout the buying process. The token payment system is secure and convenient."</p>
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-fuchsia-500 to-pink-600 flex items-center justify-center text-white font-bold">
            AM
          </div>
          <div>
            <div class="font-semibold">Arjun Mehta</div>
            <div class="text-sm text-slate-400">Plot Owner, Gurgaon</div>
          </div>
        </div>
      </div>
      
      <!-- Review 4 -->
      <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700 hover:border-blue-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center gap-1 mb-4">
          <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          <span class="text-sm text-slate-400 ml-2">5.0</span>
        </div>
        <p class="text-slate-300 mb-6 leading-relaxed">"EstateHub helped us find our first home! The interface is user-friendly and the property details are comprehensive. We love our new flat in Thane. Thank you EstateHub!"</p>
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center text-white font-bold">
            SG
          </div>
          <div>
            <div class="font-semibold">Sneha Gupta</div>
            <div class="text-sm text-slate-400">First-time Buyer, Thane</div>
          </div>
        </div>
      </div>
      
      <!-- Review 5 -->
      <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700 hover:border-orange-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center gap-1 mb-4">
          <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          <span class="text-sm text-slate-400 ml-2">5.0</span>
        </div>
        <p class="text-slate-300 mb-6 leading-relaxed">"Exceptional service! I was looking for a luxury apartment and EstateHub delivered exactly what I wanted. The virtual tours and detailed descriptions saved me so much time."</p>
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white font-bold">
            VT
          </div>
          <div>
            <div class="font-semibold">Vikram Tiwari</div>
            <div class="text-sm text-slate-400">Luxury Buyer, Mumbai</div>
          </div>
        </div>
      </div>
      
      <!-- Review 6 -->
      <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700 hover:border-purple-500/30 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center gap-1 mb-4">
          <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          <span class="text-sm text-slate-400 ml-2">5.0</span>
        </div>
        <p class="text-slate-300 mb-6 leading-relaxed">"Outstanding platform! The search functionality is powerful and I found multiple options in my budget. The team's expertise in real estate is evident. Highly satisfied with my purchase!"</p>
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white font-bold">
            NK
          </div>
          <div>
            <div class="font-semibold">Neha Kulkarni</div>
            <div class="text-sm text-slate-400">Investor, Bangalore</div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Trust Indicators -->
    <div class="mt-16 text-center">
      <div class="inline-flex items-center gap-8 px-8 py-4 bg-slate-800/60 rounded-2xl border border-slate-700">
        <div class="text-center">
          <div class="text-2xl font-bold text-yellow-400">4.9/5</div>
          <div class="text-sm text-slate-400">Average Rating</div>
        </div>
        <div class="w-px h-8 bg-slate-600"></div>
        <div class="text-center">
          <div class="text-2xl font-bold text-emerald-400">200+</div>
          <div class="text-sm text-slate-400">Happy Customers</div>
        </div>
        <div class="w-px h-8 bg-slate-600"></div>
        <div class="text-center">
          <div class="text-2xl font-bold text-indigo-400">98%</div>
          <div class="text-sm text-slate-400">Satisfaction Rate</div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__.'/includes/footer.php'; ?>
