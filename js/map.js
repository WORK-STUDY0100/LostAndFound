(() => {
    const modal = document.getElementById("mapModal");
    if (!modal) return;

    const openBtn = document.getElementById("openMapBtn");
    const backBtn = document.getElementById("mapBackBtn");
    const floorTabs = document.getElementById("mainstreamTabs");
    const allBuildingBtn = document.getElementById("mapAllBuildingBtn");
    const subtitle = document.getElementById("mapSubtitle");
    const tooltip = document.getElementById("mapTooltip");
    const views = modal.querySelectorAll("[data-map-view]");
    const tabBtns = modal.querySelectorAll("[data-map-switch]");

    let currentBuilding = "";

    function goToLocation(locationValue) {
        const url = new URL(window.location.href);
        url.searchParams.set("location", locationValue);
        window.location.href = url.toString();
    }

    function showMap(mapName, buildingName = "") {
        views.forEach((v) => v.classList.toggle("active", v.dataset.mapView === mapName));

        const isMain = mapName === "campus_main";
        const isMainstream = mapName.startsWith("mainstream_");

        backBtn.hidden = isMain;
        floorTabs.hidden = !isMainstream;

        if (isMain) {
            currentBuilding = "";
            allBuildingBtn.hidden = true;
            subtitle.textContent = "Select a building or outdoor area";
        } else {
            if (buildingName) currentBuilding = buildingName;
            allBuildingBtn.hidden = !currentBuilding;
            allBuildingBtn.textContent = `All items in ${currentBuilding}`;
            subtitle.textContent = `${currentBuilding} — click a room or area to filter`;
        }

        tabBtns.forEach((btn) => btn.classList.toggle("active", btn.dataset.mapSwitch === mapName));
    }

    function openModal() {
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        showMap("campus_main");
    }

    function closeModal() {
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");
        tooltip.hidden = true;
    }

    openBtn?.addEventListener("click", openModal);
    backBtn.addEventListener("click", () => showMap("campus_main"));
    allBuildingBtn.addEventListener("click", () => {
        if (currentBuilding) goToLocation(currentBuilding);
    });

    modal.querySelectorAll("[data-map-close]").forEach((el) => {
        el.addEventListener("click", closeModal);
    });

    tabBtns.forEach((btn) => {
        btn.addEventListener("click", () => showMap(btn.dataset.mapSwitch, "Mainstream"));
    });

    modal.querySelectorAll(".map-zone").forEach((zone) => {
        zone.addEventListener("click", () => {
            if (zone.dataset.openMap) {
                showMap(zone.dataset.openMap, zone.dataset.building || "");
            } else if (zone.dataset.location) {
                goToLocation(zone.dataset.location);
            }
        });

        zone.addEventListener("mouseenter", () => {
            tooltip.textContent = zone.dataset.label || "";
            tooltip.hidden = !tooltip.textContent;
        });

        zone.addEventListener("mousemove", (e) => {
            tooltip.style.left = `${e.clientX + 12}px`;
            tooltip.style.top = `${e.clientY + 12}px`;
        });

        zone.addEventListener("mouseleave", () => {
            tooltip.hidden = true;
        });
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("is-open")) {
            closeModal();
        }
    });
})();