document.addEventListener("DOMContentLoaded", () => {
  // Job Filters on Front Page
  const searchInput = document.getElementById("searchInput");
  const deptFilter = document.getElementById("deptFilter");
  const locFilter = document.getElementById("locFilter");
  const roleCount = document.getElementById("roleCount");
  const cards = Array.from(document.querySelectorAll(".job-card"));

  if (searchInput && deptFilter && locFilter && cards.length) {
    const filterJobs = () => {
      const q = searchInput.value.toLowerCase().trim();
      const d = deptFilter.value.toLowerCase();
      const l = locFilter.value.toLowerCase();
      let visible = 0;

      cards.forEach(card => {
        const title = (card.dataset.title || "").toLowerCase();
        const dept = (card.dataset.dept || "").toLowerCase();
        const loc = (card.dataset.loc || "").toLowerCase();
        const matchQ = !q || title.includes(q) || dept.includes(q);
        const matchD = d === "all" || dept === d;
        const matchL = l === "all" || loc === l;
        if (matchQ && matchD && matchL) {
          card.style.display = "flex";
          visible++;
        } else {
          card.style.display = "none";
        }
      });

      if (roleCount) roleCount.textContent = visible;
    };

    searchInput.addEventListener("input", filterJobs);
    deptFilter.addEventListener("change", filterJobs);
    locFilter.addEventListener("change", filterJobs);
  }

  // Office Tabs (Reads data dynamically from button data-* attributes, no hardcoded demo data)
  document.querySelectorAll(".tab-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const panel = document.getElementById("officePanel");
      if (!panel) return;

      const title = btn.dataset.title || btn.textContent.trim();
      const addr = btn.dataset.addr || "";
      const focus = btn.dataset.focus || "";

      panel.innerHTML = `
        <h3>${title}</h3>
        ${addr ? `<p>${addr}</p>` : ""}
        ${focus ? `<p style="margin-top: 8px; font-weight: 600; color: var(--purple);">${focus}</p>` : ""}
      `;
    });
  });

  // FAQ Accordion
  document.querySelectorAll(".faq-q").forEach(q => {
    q.addEventListener("click", () => {
      q.parentElement.classList.toggle("open");
    });
  });
});