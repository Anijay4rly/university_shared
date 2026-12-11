<footer class="public-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand-section">
                <div class="footer-brand">
                    <div class="mark mark-sm">{{ strtoupper(substr(config('app.name', 'Laravel'), 0, 1)) }}</div>
                    {{ config('app.name', 'Laravel') }}
                </div>
                <p class="public-footer-tagline">
                    Complete role-based access control for universities. Manage students, workers, and academic results from one secure platform.
                </p>
                <div class="footer-socials">
                    <a href="#" aria-label="Twitter"><svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg></a>
                    <a href="#" aria-label="Facebook"><svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.082 3.168 9.424 7.627 10.988v-6.987h-3.038v-3.746h3.038V9.39c0-3.006 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.746h-2.796v8.902c-1.491-.002-2.856-.307-4.253-.932V12.073z"/></svg></a>
                    <a href="#" aria-label="Instagram"><svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584-.012 4.85.075 3.252.224 4.77 1.042 5.72 2.09 1.195 1.316 1.807 3.228 1.893 5.546.095 2.531-.028 3.662-.662 4.633-.647.987-1.584 1.64-2.699 1.947-2.318.634-3.62.97-3.962 1.112-.322.134-.67.277-1.055.482-1.275.68-2.034 1.472-2.034 3.256 0 .697.22 1.338.598 1.836 1.034 1.364 3.136 2.034 5.07 2.034 1.931 0 4.033-.67 5.394-1.76 2.67-2.133 4.084-5.628 2.767-8.558-.385-.899-.83-1.69-1.338-2.34-.562-.72-.867-1.206-.867-1.457v-.056c0-.275-.134-.562-.43-.777-.742-.562-1.869-1.05-3.508-1.05-1.897 0-3.148.648-3.977 1.424-.416.378-.727.867-1.055 1.47-.293.533-.529 1.2-.529 1.954v.049c0 .562.293 1.079.776 1.463 1.195.959 2.344 1.413 4.008 1.413 1.762 0 3.17-.659 4.274-1.709 1.099-1.046 1.943-2.47 2.045-4.084.036-.776-.023-1.607-.384-2.362-.598-1.275-1.733-2.228-3.42-2.66-2.144-.543-3.784-.543-4.762-.506-2.874.094-4.093 1.145-4.772 2.273-.543.919-.647 2.084-.158 3.309.276.681.919 1.249 1.947 1.584 2.274.743 4.631 1.115 5.825 1.115q.524 0 1.062-.074c2.223-.324 4.207-1.375 5.716-2.956 1.427-1.504 2.117-3.358 2.124-5.062.011-1.826-.652-3.456-2.124-4.902-1.504-1.458-3.925-2.472-6.932-2.472"/></svg></a>
                    <a href="#" aria-label="LinkedIn"><svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11.49 6.329v6.167H7.492v-6.167zm3.197 6.167v-2.08c0-.988-.01-1.521-.598-1.954-.592-.434-1.492-.649-2.66-.649-1.719 0-2.769 1.041-2.769 2.668v2.081H8.493v-6.167h4.146v1.328c0 .571.338.964.98.964.648 0 1.155-.412 1.155-1.016v-1.276h2.658v2.089zM15.19 3.26c-1.719 0-2.77 1.05-2.77 2.769 0 1.72 1.05 2.769 2.77 2.769s2.769-1.05 2.769-2.769c0-1.72-1.05-2.769-2.77-2.769z"/></svg></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Product</h4>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#stats">Institution Stats</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="{{ route('apply') }}">Apply Now</a></li>
                    <li><a href="{{ route('login') }}">Sign In</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Platform</h4>
                <ul>
                    <li><a href="#">User Management</a></li>
                    <li><a href="#">Role-Based Access</a></li>
                    <li><a href="#">Students & Workers</a></li>
                    <li><a href="#">Academic Results</a></li>
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Reports</a></li>
                </ul>
            </div>

            <div class="footer-section footer-contact">
                <h4>Contact</h4>
                <p>
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 05l12 0 .001-.002L15 5l3 3m0 0m-3 3h-1.832a3.297 3.297 0 01-3.272-3.272v-1.832z"/></svg>
                    support@universityshared.edu
                </p>
                <p>
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    123 Education Ave, Campus City, ED 10001
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ now()->year }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
