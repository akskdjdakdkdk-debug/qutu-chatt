const balKey = "qutu_bal_v1";
let bal = Number(localStorage.getItem(balKey) || 0);
let seciliRol = "Gizli Admin";
let cinsFiltr = "all";
let saniye = 60;

const users = [
  { ad: "Elvin", cins: "male", rol: "İstifadəçi", ban: false },
  { ad: "Aysel", cins: "female", rol: "VIP", ban: false },
  { ad: "Kamran", cins: "male", rol: "Admin", ban: false }
];

const mesajlar = [
  { ad: "Sistem", rol: "Sistem", cins: "all", metn: "CHAT.QUTU.AZ aktivdir." }
];

const rolBadge = document.getElementById("rolBadge");
const rolSelect = document.getElementById("rolSelect");
const balText = document.getElementById("balText");
const timerText = document.getElementById("timerText");
const chatMessages = document.getElementById("chatMessages");
const chatForm = document.getElementById("chatForm");
const chatInput = document.getElementById("chatInput");
const adminDrawer = document.getElementById("adminDrawer");
const userList = document.getElementById("userList");

function renderBal() {
  balText.textContent = String(bal);
  localStorage.setItem(balKey, String(bal));
}

function renderMesajlar() {
  chatMessages.innerHTML = "";
  mesajlar
    .filter((m) => cinsFiltr === "all" || m.cins === cinsFiltr || m.cins === "all")
    .forEach((m) => {
      const div = document.createElement("div");
      div.className = "msg";
      div.innerHTML = `<div class="msg-meta"><span>${m.ad} (${m.rol})</span><span>indi</span></div><div>${m.metn}</div>`;
      chatMessages.appendChild(div);
    });
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function renderAdmin() {
  userList.innerHTML = "";
  users.forEach((u, i) => {
    const row = document.createElement("div");
    row.className = "user-row";
    row.innerHTML = `<span>${u.ad} · ${u.rol} ${u.ban ? "(BAN)" : ""}</span><div><button onclick="toggleBan(${i})">${u.ban ? "Aç" : "Ban"}</button></div>`;
    userList.appendChild(row);
  });
}

window.toggleBan = (i) => {
  users[i].ban = !users[i].ban;
  renderAdmin();
};

rolSelect.addEventListener("change", (e) => {
  seciliRol = e.target.value;
  rolBadge.textContent = seciliRol;
});

document.getElementById("adminBtn").addEventListener("click", () => {
  adminDrawer.hidden = !adminDrawer.hidden;
  renderAdmin();
});

document.getElementById("balBtn").addEventListener("click", () => {
  bal += 50;
  renderBal();
});

document.getElementById("anaBtn").addEventListener("click", () => {
  cinsFiltr = "all";
  adminDrawer.hidden = true;
  renderMesajlar();
});

document.getElementById("filterMale").addEventListener("click", () => {
  cinsFiltr = "male";
  renderMesajlar();
});

document.getElementById("filterFemale").addEventListener("click", () => {
  cinsFiltr = "female";
  renderMesajlar();
});

chatForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const metn = chatInput.value.trim();
  if (!metn) return;
  mesajlar.push({ ad: "Sən", rol: seciliRol, cins: "all", metn });
  chatInput.value = "";
  renderMesajlar();
});

setInterval(() => {
  saniye -= 1;
  if (saniye <= 0) {
    saniye = 60;
    bal += 50;
    renderBal();
  }
  timerText.textContent = `00:${String(saniye).padStart(2, "0")}`;
}, 1000);

renderBal();
renderMesajlar();
