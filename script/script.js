// =============================================
//  ហាងម្ហូប BITES — script.js (ភាសាខ្មែរ)
// =============================================

// ===== ទិន្នន័យម្ហូប =====
const foods = [
  {
  id: 30,
  name: "Chocolate Cake",
  category: "dessert",
  emoji: "",
  image: "assets/Dessert/Chocolate.jpg",
  price: 6.99,
  desc: "នំសូកូឡា មានរសជាតិផ្អែមឆ្ងាញ់",
  rating: 4.8,
  reviews: 120,
  badge: "ថ្មី"
  },
  // ── ម្ហូបខ្មែរ ──────────────────────────────
  {
    id: 1, name: "អាម៉ុក ត្រី", category: "khmer", emoji: "",
    image: "assets/Khmer_food/Amok.jpg",
    price: 9.99,
    desc: "ម្ហូបជាតិដ៏ល្បី — ត្រីស្ងោរក្នុងខ្ទិ៍ គ្រឿង ស្លឹកក្រូចសើច និងម្ទេស។",
    rating: 4.9, reviews: 480, badge: "ម្ហូបជាតិ"
  },
  {
    id: 2, name: "បាយសាច់ជ្រូក", category: "khmer", emoji: "",
    image: "assets/Khmer_food/Bay.jpg", // ប្តូរឈ្មោះតាម file ជាក់ស្តែង
    price: 7.50,
    desc: "បាយសក្តៅៗ ជាមួយសាច់ជ្រូកអាំងទន់ៗ និងជ្រក់ត្រសក់ — អាហារពេលព្រឹកដ៏ល្អបំផុត។",
    rating: 4.8, reviews: 390, badge: "ពេញនិយម"
  },

  // ── ភីហ្សា ─────────────────────────────────
  {
    id: 5, name: "ភីហ្សា ម៉ាហ្គារីតា", category: "pizza", emoji: "",
    image: "assets/Pizza/Margherita.jpg",
    price: 12.99,
    desc: "ទឹកប៉េងប៉ោះ San Marzano ឈីស mozzarella ស្រស់ និងស្លឹក basil។",
    rating: 4.8, reviews: 320, badge: "ពេញនិយម"
  },

  // ── បឺហ្គឺ ──────────────────────────────────
  {
    id: 8, name: "បឺហ្គឺ Smash ពីរជាន់", category: "burger", emoji: "",
    image: "assets/Burger/Cheeseburger.jpg",
    price: 13.99,
    desc: "សាច់គោ smash ពីរជាន់ ឈីស American ត្រសក់ និងទឹកជ្រលក់ពិសេស។",
    rating: 4.9, reviews: 512, badge: "លក់ដាច់"
  },

  // ── មីស្ងោរ ─────────────────────────────────
  {
    id: 11, name: "រ៉ាម៉ែន Tonkotsu", category: "noodles", emoji: "",
    image: "assets/Boiled_noodle/Glassnoodles.jpg",
    price: 14.50,
    desc: "ស៊ុបឆ្អឹងជ្រូកដ៏ឈ្ងុយឆ្ងាញ់ សាច់ជ្រូកបំពង និងស៊ុតជ័រពងទា។",
    rating: 4.9, reviews: 430, badge: "គេចូលចិត្ត"
  },

  // ── សូស៊ី ───────────────────────────────────
  {
    id: 14, name: "រ៉ូល Salmon Dragon", category: "sushi", emoji: "",
    image: "assets/Sushi/Salmonnigiri.jpg",
    price: 18.99,
    desc: "បង្គា tempura ខាងក្នុង ស្រោបដោយសាច់ត្រី salmon ស្រស់ និង avocado។",
    rating: 4.9, reviews: 295, badge: "ថ្មី"
  },

  // ── ភេសជ្ជៈ ─────────────────────────────────
  {
    id: 21, name: "កាហ្វេត្រជាក់", category: "drinks", emoji: "",
    image: "assets/Drink/Icedcoffee.jpg",
    price: 4.99,
    desc: "គ្រាប់កាហ្វេលីងថ្មីៗ រសជាតិដិតឈ្ងុយ រលោង ជួយឱ្យស្បែកកាយស្រស់ស្រាយ។",
    rating: 4.9, reviews: 520, badge: "លក់ដាច់"
  },
];

// ───── បន្ថែមរូបភាពទៅតាម Item ផ្សេងទៀតតាមទម្រង់ខាងលើ... ─────

const catLabels = {
  khmer:   "ម្ហូបខ្មែរ",
  pizza:   "ភីហ្សា",
  burger:  "បឺហ្គឺ",
  noodles: "មីស្ងោរ",
  sushi:   "សូស៊ី",
  dessert: "បង្អែម",
  drinks:  "ភេសជ្ជៈ",
};

const badgeClass = {
  "ម្ហូបជាតិ":      "badge-nation",
  "ថ្មី":           "badge-new",
  "ជម្រើសចុងភៅ":   "badge-chef",
  "លក់ដាច់":      "badge-nation",
  "ពេញនិយម":     "badge-new"
};

// ───── STATE ─────
let cart = JSON.parse(localStorage.getItem('bites_cart') || '[]');
let activeCategory = 'all';
let searchQuery = '';

// ───── INIT ─────
document.addEventListener('DOMContentLoaded', () => {
  renderFoods(foods);
  syncCartUI();
  window.addEventListener('scroll', () => {
    document.getElementById('mainHeader').style.boxShadow =
      window.scrollY > 40 ? '0 4px 30px rgba(0,0,0,0.6)' : 'none';
  });
});

// ───── RENDER (Updated for Full Images) ─────
function renderFoods(items) {
  const grid = document.getElementById('foodGrid');
  const empty = document.getElementById('emptyState');

  if (!items.length) {
    grid.innerHTML = '';
    empty.style.display = 'block';
    return;
  }
  empty.style.display = 'none';

  grid.innerHTML = items.map((f, i) => {
    const bClass = f.badge ? (badgeClass[f.badge] || '') : '';
    const badge = f.badge ? `<span class="food-badge ${bClass}">${f.badge}</span>` : '';

    // បង្ហាញរូបភាពពេញផ្ទៃកាត
    const thumb = f.image
      ? `<img src="${f.image}" class="food-img-full" alt="${f.name}" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">`
      : `<div class="food-emoji">${f.emoji}</div>`;

    return `
    <div class="food-card" style="animation-delay:${i * 0.045}s">
      <div class="food-thumb" data-cat="${f.category}">
        ${thumb}
        ${badge}
      </div>
      <div class="food-body">
        <p class="food-cat-label" data-cat="${f.category}">${catLabels[f.category] || f.category}</p>
        <h3 class="food-name">${f.name}</h3>
        <p class="food-stars">${stars(f.rating)}<span>(${f.reviews.toLocaleString()})</span></p>
        <p class="food-desc">${f.desc}</p>
        <div class="food-footer-row">
          <div class="food-price"><sup>$</sup>${f.price.toFixed(2)}</div>
          <button class="add-btn" onclick="addToCart(${f.id})" title="បន្ថែមទៅកន្ត្រក">+</button>
        </div>
      </div>
    </div>`;
  }).join('');
}

function stars(r) {
  let s = '';
  for (let i = 0; i < Math.floor(r); i++) s += '★';
  if (r % 1 >= 0.5) s += '½';
  return s + ' ';
}

// ───── FILTER ─────
function setCategory(cat, btn) {
  activeCategory = cat;
  document.querySelectorAll('.cat').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  applyFilters();
}

function filterFoods() {
  searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
  applyFilters();
}

function applyFilters() {
  let res = foods;
  if (activeCategory !== 'all') res = res.filter(f => f.category === activeCategory);
  if (searchQuery) res = res.filter(f =>
    f.name.toLowerCase().includes(searchQuery) ||
    f.desc.toLowerCase().includes(searchQuery)
  );
  renderFoods(res);
}

// ───── CART ─────
// ───── CART FUNCTIONS ─────

// ១. បន្ថែមទំនិញទៅក្នុងកន្ត្រក (Database)
function addToCart(id) {
  fetch('backend/add_to_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ food_id: id })
  })
  .then(response => {
      if (!response.ok) throw new Error("Network response was not ok");
      return response.json();
  })
  .then(data => {
    if(data.success) { 
        toast("✅ ថែមរួចរាល់!"); 
        updateCartUI(); // ហៅមក Update ទិន្នន័យថ្មីភ្លាមៗ
    } else {
        toast("❌ " + (data.message || "មិនអាចថែមបានទេ"));
    }
  })
  .catch(error => {
      console.error('Error:', error);
      toast("⚠️ សូម Login ជាមុនសិន!");
  });
}

// ២. ទាញទិន្នន័យកន្ត្រកពី Database មកបង្ហាញ
function updateCartUI() {
    fetch('backend/get_cart.php') 
    .then(res => {
        if (!res.ok) throw new Error("រកមិនឃើញ File get_cart.php ទេ");
        return res.json();
    })
    .then(data => {
        // បំប្លែងទិន្នន័យពី Database ឱ្យទៅជាទម្រង់ Array ដែល JS ងាយស្រួលគណនា
        cart = data.map(item => ({
            id: parseInt(item.id),
            qty: parseInt(item.qty),
            price: parseFloat(item.price),
            name: item.name,
            image: item.image
        }));
        
        syncCartUI(); // បោះទិន្នន័យទៅបង្ហាញលើ UI
    })
    .catch(err => console.error("Error loading cart:", err));
}

// ៣. ផ្លាស់ប្តូរចំនួនទំនិញក្នុង Sidebar (Update ទៅកាន់ Database វិញ)
function changeQty(id, d) {
  // ក្នុងករណីប្រើ Database អ្នកគួរតែមាន File 'backend/update_qty.php'
  fetch('backend/update_qty.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ food_id: id, delta: d })
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
        updateCartUI(); // Refresh UI ឡើងវិញ
    }
  })
  .catch(err => console.error("Error updating qty:", err));
}

// ៤. បង្ហាញទិន្នន័យលើប៊ូតុង Navbar និងក្នុង Sidebar
function syncCartUI() {
  // គណនាចំនួនសរុប និងតម្លៃសរុប
  const totalQty = cart.reduce((s, c) => s + (parseInt(c.qty) || 0), 0);
  const subtotal = cart.reduce((s, c) => s + (parseInt(c.qty) || 0) * (parseFloat(c.price) || 0), 0);
  const delivery = cart.length ? 2.00 : 0;
  const grand = subtotal + delivery;

  // បង្ហាញលេខលើប៊ូតុងកន្ត្រកក្នុង Navbar
  const cartCountEl = document.getElementById('cartCount');
  if (cartCountEl) {
      cartCountEl.textContent = totalQty;
  }

  const itemsEl = document.getElementById('cartItems');
  const footerEl = document.getElementById('cartFooter');

  if (!cart.length) {
    if (itemsEl) {
      itemsEl.innerHTML = `
        <div class="cart-empty">
          <div class="cart-empty-icon">🛒</div>
          <p>កន្ត្រករបស់អ្នកទទេ</p>
          <span>បន្ថែមម្ហូបដែលអ្នកចូលចិត្ត</span>
        </div>`;
    }
    if (footerEl) footerEl.style.display = 'none';
    return;
  }

  // បង្ហាញទំនិញក្នុង Sidebar
  if (itemsEl) {
    itemsEl.innerHTML = cart.map(c => `
      <div class="cart-item">
        <div class="cart-item-thumb">
          <img src="${c.image}" style="width:100%; height:100%; object-fit:cover; border-radius:8px;" onerror="this.src='assets/default.png'">
        </div>
        <div class="cart-item-info">
          <div class="cart-item-name">${c.name}</div>
          <div class="cart-item-price">$${(c.price * c.qty).toFixed(2)}</div>
        </div>
        <div class="cart-item-controls">
          <button class="qty-btn" onclick="changeQty(${c.id},-1)">−</button>
          <span class="qty-val">${c.qty}</span>
          <button class="qty-btn" onclick="changeQty(${c.id},1)">+</button>
        </div>
      </div>`).join('');
  }

  // Update តម្លៃសរុប
  if (document.getElementById('cartSubtotal')) {
      document.getElementById('cartSubtotal').textContent = `$${subtotal.toFixed(2)}`;
  }
  if (document.getElementById('cartTotal')) {
      document.getElementById('cartTotal').textContent = `$${grand.toFixed(2)}`;
  }
  if (footerEl) footerEl.style.display = 'block';
}

// ៥. បើក/បិទ Sidebar កន្ត្រក
function toggleCart() {
  const sidebar = document.getElementById("cartSidebar");
  const overlay = document.getElementById("cartOverlay");
  if (sidebar) sidebar.classList.toggle("open");
  if (overlay) overlay.classList.toggle("open");
  document.body.classList.toggle("cart-open");
}

// ៦. បញ្ជាទិញ (Checkout)
function checkout() {
  if (!cart.length) return;
  toast('🎉 បញ្ជាទិញបានជោគជ័យ! សូមអរគុណ!');
  // នៅទីនេះអ្នកអាចបន្ថែម fetch ទៅកាន់ File checkout.php ដើម្បីសម្អាត Table cart ក្នុង DB
  cart = []; 
  syncCartUI();
  setTimeout(() => {
    toggleCart();
  }, 1800);
}

// ───── TOAST ─────
let _toastTimer;
function toast(msg) {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.classList.add('show');
  clearTimeout(_toastTimer);
  _toastTimer = setTimeout(() => el.classList.remove('show'), 2800);
}
// ដាក់កូដនេះក្នុង <script> ឬ script.js របស់បង
function toggleSidebar() {
    const sidebar = document.getElementById('userSidebar'); // ត្រូវប្រាកដថា ID នេះដូចក្នុង HTML
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebar) {
        sidebar.classList.toggle('active'); // បើក/បិទ Sidebar
    }
    if (overlay) {
        overlay.classList.toggle('active'); // បើក/បិទ ផ្ទាំងខ្មៅ Overlay
    }
}
// បន្ថែម Code នេះចូលក្នុង script.js របស់អ្នក
window.onload = function() {
    const savedRole = localStorage.getItem('userRole');
    const roleBadge = document.querySelector('.role-badge');
    const userName = document.querySelector('.user-name');

    if (savedRole === 'admin') {
        roleBadge.innerText = 'Administrator';
        roleBadge.style.background = '#e74c3c'; // ពណ៌ក្រហមសម្រាប់ Admin
        roleBadge.style.color = 'white';
        if(userName) userName.innerText = 'THORNG DY (Admin)';
    } else if (savedRole === 'user') {
        roleBadge.innerText = 'Customer';
        roleBadge.style.background = '#e0e0e0';
        roleBadge.style.color = '#333';
    }
}

// ប៊ូតុង Logout ដើម្បីសម្អាត Role
function logout() {
    localStorage.removeItem('userRole');
    window.location.href = 'auth.html';
}