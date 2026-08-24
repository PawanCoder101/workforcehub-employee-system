<!-- Professional Bootstrap Pink/Purple Gradient Spinner Loader -->
<div id="formLoader">
  <div class="loader-box">
    <div class="spinner-border custom-spinner" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
    <span class="loading-text" id="loaderText">Please wait...</span>
  </div>
</div>

<style>
#formLoader {
  position: fixed;
  inset: 0;
  background-color: var(--bg-main, #07050f);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 999999;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.2s ease, visibility 0.2s ease;
}

#formLoader.active {
  opacity: 1;
  visibility: visible;
}

.loader-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 18px;
}

/* Bootstrap Custom Gradient Spinner */
.custom-spinner {
  width: 3.5rem;
  height: 3.5rem;
  border-width: 0.35em;
  border-color: #db2777;
  border-right-color: transparent;
  animation: spinner-border 0.75s linear infinite;
  filter: drop-shadow(0 0 10px rgba(219, 39, 119, 0.4));
}

.loading-text {
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  font-size: 0.95rem;
  font-weight: 500;
  letter-spacing: 0.4px;
  color: var(--text-main, #f8fafc);
}
</style>

<script>
    window.showLoader = function(text = "Please wait...") {
        const loader = document.getElementById("formLoader");
        const textEl = document.getElementById("loaderText");
        if(textEl) textEl.innerText = text;
        if(loader) loader.classList.add("active");
    };

    window.hideLoader = function() {
        const loader = document.getElementById("formLoader");
        if(loader) loader.classList.remove("active");
    };
</script>