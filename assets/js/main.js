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

  // Office Tabs (Strictly no personal names)
  const offices = {
    london: {
      title: "London Head Office",
      addr: "ESL Office 256B, 182-184 High Street North, London, E6 2JA, UK",
      focus: "Executive Desk • Planning, Architecture & Party Wall"
    },
    newport: {
      title: "South Wales & Newport Hub",
      addr: "Newport, Cardiff, Caerphilly, Monmouthshire & Swansea",
      focus: "Statutory LPA & Building Control Coordination"
    },
    bristol: {
      title: "Bristol & West of England",
      addr: "Clifton, Bedminster, Filton, Bath & North Somerset",
      focus: "Extensions, Lofts & HMO Reconfigurations"
    },
    north: {
      title: "Northern England Hub",
      addr: "Leeds, Manchester & Sheffield",
      focus: "Commercial Conversions & Multi-Unit Portfolios"
    },
    dhaka: {
      title: "Overseas / Dhaka Desk",
      addr: "Dhaka, Bangladesh — Regional Coordination Desk",
      focus: "International Coordination & Technical BIM Support"
    }
  };

  document.querySelectorAll(".tab-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      const o = offices[btn.dataset.office];
      const panel = document.getElementById("officePanel");
      if (o && panel) {
        panel.innerHTML = `
          <h3>${o.title}</h3>
          <p>${o.addr}</p>
          <p style="margin-top: 8px; font-weight: 600; color: var(--purple);">${o.focus}</p>
        `;
      }
    });
  });

  // FAQ Accordion
  document.querySelectorAll(".faq-q").forEach(q => {
    q.addEventListener("click", () => {
      q.parentElement.classList.toggle("open");
    });
  });
});
