const topBtn = document.getElementById("backTop");

window.addEventListener("scroll", () => {
    if (topBtn) {
        topBtn.style.display = window.scrollY > 300 ? "block" : "none";
    }
});

if (topBtn) {
    topBtn.onclick = () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    };
}

let sliderImages = document.querySelectorAll('.slider img');
let currIndex = 0;

function showImage(index) {
    if (!sliderImages.length) return;
    sliderImages.forEach(img => img.classList.remove("active"));
    sliderImages[index].classList.add("active");
}

function slider(n) {
    if (!sliderImages.length) return;
    currIndex += n;
    if (currIndex < 0) currIndex = sliderImages.length - 1;
    else if (currIndex >= sliderImages.length) currIndex = 0;
    showImage(currIndex);
}

function startSlider() {
    if (!sliderImages.length) return;
    setInterval(() => slider(1), 4000);
}

document.querySelectorAll(".faq-item").forEach(item => {
    item.addEventListener("click", () => {
        const answer = item.querySelector(".faq-answer");
        if (answer) answer.classList.toggle("show");
    });
});

window.addEventListener("scroll", () => {
    const progress = document.getElementById("scroll-progress");
    if (progress) {
        let value = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
        progress.style.width = value + "%";
    }
});

const words = ["Vintage Style", "Sustainable Fashion", "Unique Finds", "Save Money", "Eco-Friendly"];
let idx = 0;
const rotatingEl = document.getElementById("rotating");

if (rotatingEl) {
    setInterval(() => {
        idx = (idx + 1) % words.length;
        rotatingEl.textContent = "♻️ AboShoghi Thrifting — " + words[idx];
    }, 2500);
}

window.addEventListener("load", () => {
    alert("👋 Welcome to AboShoghi Thrifting! Discover pre-loved fashion at great prices.");
    
    let visitAgain = confirm("🎯 Do you want to receive exclusive offers and updates?");
    if (visitAgain) {
        let email = prompt("📧 Please enter your email to subscribe:", "your@email.com");
        if (email && email.includes("@")) {
            alert("✅ Thank you! You'll receive our latest thrift deals.");
        } else if (email) {
            alert("⚠️ Invalid email format. You can subscribe later.");
        }
    } else {
        alert("👍 No problem! You can always check back for new arrivals.");
    }
});

function confirmPurchase(productName) {
    return confirm(`🛍️ Would you like to view details for "${productName}"?`);
}

function subscribeNewsletter() {
    let name = prompt("📝 Enter your name for our newsletter:");
    if (name && name.trim() !== "") {
        alert(`✨ Thanks ${name}! You're now subscribed to AboShoghi Thrifting.`);
        return true;
    }
    return false;
}

window.confirmPurchase = confirmPurchase;
window.subscribeNewsletter = subscribeNewsletter;

startSlider();