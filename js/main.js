// EASY FLAG 3 (Browser console)
// Open your DevTools -> Console to see the flag:
console.log("OSCTF{easy_console_flag_2025}");
document.addEventListener("DOMContentLoaded", () => {
  const hint = document.querySelector(".hints");
  if (hint) {
    const p = document.createElement("p");
    p.style.fontSize = "13px";
    p.style.color = "#335";
    p.textContent = "Tip: open DevTools (F12) and check Console.";
    hint.appendChild(p);
  }
});
