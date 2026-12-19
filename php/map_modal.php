<div id="mapModal" class="map-modal" aria-hidden="true">
    <div class="map-modal-backdrop" data-map-close></div>
    <div class="map-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="mapModalTitle">
        <div class="map-modal-header">
            <div>
                <h2 id="mapModalTitle">Search by Campus Map</h2>
                <p class="map-modal-subtitle" id="mapSubtitle">Select a building or outdoor area</p>
            </div>
            <button type="button" class="map-close-btn" data-map-close aria-label="Close map">&times;</button>
        </div>

        <div class="map-toolbar">
            <button type="button" class="map-btn" id="mapBackBtn" hidden>&larr; Back to Campus</button>
            <div class="map-floor-tabs" id="mainstreamTabs" hidden>
                <button type="button" class="map-btn active" data-map-switch="mainstream_f1">Floor 1</button>
                <button type="button" class="map-btn" data-map-switch="mainstream_f2">Floor 2</button>
            </div>
            <button type="button" class="map-btn map-btn-primary" id="mapAllBuildingBtn" hidden>All items here</button>
        </div>

        <div class="map-stage">
            <!-- 1. Campus Main -->
            <div class="map-view active" data-map-view="campus_main">
                <img src="images/maps/campus_main.jpg" alt="University Campus Overview">
                <svg viewBox="0 0 1000 562" preserveAspectRatio="none">
                    <rect class="map-zone" x="30" y="85" width="530" height="190" rx="12" data-open-map="credit_labs" data-building="Credit" data-label="Credit Building"></rect>
                    <rect class="map-zone" x="30" y="315" width="530" height="210" rx="12" data-open-map="mainstream_f1" data-building="Mainstream" data-label="Mainstream Building"></rect>
                    <rect class="map-zone" x="610" y="60" width="360" height="280" rx="12" data-location="Campus Garden & Seating" data-label="Campus Garden & Seating"></rect>
                    <rect class="map-zone" x="600" y="350" width="360" height="180" rx="12" data-location="Parking Lot" data-label="Parking Lot"></rect>
                </svg>
            </div>

            <!-- 2. Mainstream Floor 1 -->
            <div class="map-view" data-map-view="mainstream_f1">
                <img src="images/maps/mainstream_f1.jpg" alt="Mainstream Building Floor 1">
                <svg viewBox="0 0 1000 562" preserveAspectRatio="none">
                    <rect class="map-zone" x="50" y="80" width="160" height="200" rx="8" data-location="Mainstream - Floor 1 - Student Services" data-label="Student Services"></rect>
                    <rect class="map-zone" x="780" y="80" width="160" height="200" rx="8" data-location="Mainstream - Floor 1 - Administrative Office" data-label="Administrative Office"></rect>
                    <rect class="map-zone" x="40" y="315" width="330" height="220" rx="8" data-location="Mainstream - Floor 1 - Cafeteria & Outdoor Seating" data-label="Cafeteria & Outdoor Seating"></rect>
                    <rect class="map-zone" x="370" y="315" width="260" height="210" rx="8" data-location="Mainstream - Floor 1 - Main Entrance & Lobby" data-label="Main Entrance & Lobby"></rect>
                    <rect class="map-zone" x="630" y="315" width="150" height="115" rx="8" data-location="Mainstream - Floor 1 - Security & Reception" data-label="Security & Reception"></rect>
                </svg>
            </div>

            <!-- 3. Mainstream Floor 2 -->
            <div class="map-view" data-map-view="mainstream_f2">
                <img src="images/maps/mainstream_f2.jpg" alt="Mainstream Building Floor 2">
                <svg viewBox="0 0 1000 562" preserveAspectRatio="none">
                    <rect class="map-zone" x="50" y="80" width="315" height="200" rx="8" data-location="Mainstream - Floor 2 - Lecture Hall 1" data-label="Lecture Hall 1"></rect>
                    <rect class="map-zone" x="50" y="310" width="315" height="180" rx="8" data-location="Mainstream - Floor 2 - Lecture Hall 2" data-label="Lecture Hall 2"></rect>
                    <rect class="map-zone" x="365" y="310" width="175" height="170" rx="8" data-location="Mainstream - Floor 2 - Study Lounge" data-label="Study Lounge"></rect>
                    <rect class="map-zone" x="630" y="140" width="160" height="145" rx="8" data-location="Mainstream - Floor 2 - Section 1" data-label="Section 1"></rect>
                    <rect class="map-zone" x="790" y="80" width="155" height="205" rx="8" data-location="Mainstream - Floor 2 - Faculty Offices" data-label="Faculty Offices"></rect>
                    <rect class="map-zone" x="630" y="310" width="160" height="175" rx="8" data-location="Mainstream - Floor 2 - Section 2" data-label="Section 2"></rect>
                    <rect class="map-zone" x="790" y="310" width="155" height="175" rx="8" data-location="Mainstream - Floor 2 - Section 3" data-label="Section 3"></rect>
                </svg>
            </div>

            <!-- 4. Credit Building -->
            <div class="map-view" data-map-view="credit_labs">
                <img src="images/maps/credit_labs.jpg" alt="Credit Building Labs and Sections">
                <svg viewBox="0 0 1000 562" preserveAspectRatio="none">
                    <rect class="map-zone" x="45" y="85" width="245" height="200" rx="8" data-location="Credit - Physics Lab" data-label="Physics Lab"></rect>
                    <rect class="map-zone" x="710" y="85" width="245" height="200" rx="8" data-location="Credit - Computer Lab" data-label="Computer Lab"></rect>
                    <rect class="map-zone" x="45" y="310" width="180" height="215" rx="8" data-location="Credit - Electronics Lab" data-label="Electronics Lab"></rect>
                    <rect class="map-zone" x="225" y="310" width="175" height="180" rx="8" data-location="Credit - Section 1" data-label="Section 1"></rect>
                    <rect class="map-zone" x="400" y="310" width="200" height="215" rx="8" data-location="Credit - Main Entrance & Reception" data-label="Main Entrance & Reception"></rect>
                    <rect class="map-zone" x="600" y="310" width="175" height="180" rx="8" data-location="Credit - Section 2" data-label="Section 2"></rect>
                    <rect class="map-zone" x="775" y="310" width="180" height="215" rx="8" data-location="Credit - Section 3" data-label="Section 3"></rect>
                </svg>
            </div>

            <div id="mapTooltip" class="map-tooltip" hidden></div>
        </div>
    </div>
</div>