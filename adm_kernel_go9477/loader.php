<!-- ✅ CSS -->
<style>
#page-loader {
  position: fixed;
  inset: 0;
  background: rgba(255, 255, 255, 0.7); /* semi-transparent white */
  backdrop-filter: blur(4px); /* subtle glass blur */
  -webkit-backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  z-index: 9999;
  transition: opacity 0.5s ease, visibility 0.5s ease;
}

#page-loader.hidden {
  opacity: 0;
  visibility: hidden;
}

.dots-loader {
  display: flex;
  gap: 8px;
}

.dots-loader div {
  width: 14px;
  height: 14px;
  background: #007bff;
  border-radius: 50%;
  animation: pulse 0.9s infinite ease-in-out;
}

.dots-loader div:nth-child(2) {
  animation-delay: 0.15s;
}

.dots-loader div:nth-child(3) {
  animation-delay: 0.3s;
}

@keyframes pulse {
  0%, 100% {
    transform: scale(0.6);
    opacity: 0.6;
  }
  50% {
    transform: scale(1);
    opacity: 1;
  }
}

.loader-text {
  margin-top: 15px;
  font-family: 'Poppins', sans-serif;
  color: #333;
  letter-spacing: 0.3px;
  font-size: 15px;
  font-weight: 500;
}
</style>

<!-- ✅ HTML (place right after <body>) -->
<div id="page-loader">
  <div class="dots-loader">
    <div></div>
    <div></div>
    <div></div>
  </div>
  <div class="loader-text">Loading data... Please wait.</div>
</div>


<!-- ✅ JavaScript (place before </body>) -->
<script>
// Hide loader when everything is loaded
window.addEventListener("load", function() {
  const loader = document.getElementById("page-loader");
  if (!loader) return;
  // small delay for smooth transition
  setTimeout(() => {
    loader.classList.add("hidden");
    // remove from DOM after animation
    setTimeout(() => loader.remove(), 800);
  }, 300);
});

// Optional: show/hide manually for AJAX or actions
function showLoader(message = "Please wait...") {
  let loader = document.getElementById("page-loader");
  if (!loader) {
    loader = document.createElement("div");
    loader.id = "page-loader";
    loader.innerHTML = `
      <div class="dots-loader">
        <div></div><div></div><div></div>
      </div>
      <div class="loader-text">${message}</div>
    `;
    document.body.appendChild(loader);
  } else {
    loader.querySelector(".loader-text").textContent = message;
    loader.classList.remove("hidden");
  }
}

function hideLoader() {
  const loader = document.getElementById("page-loader");
  if (loader) {
    loader.classList.add("hidden");
    setTimeout(() => loader.remove(), 800);
  }
}
</script>
