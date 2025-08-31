<?php
// Investor section component
$business_area = isset($business_area) ? $business_area : 'general';
$investment_opportunities = [
    'logistics' => [
        'title' => 'Logistics Investment Opportunities',
        'description' => 'Join us in revolutionizing supply chain management and logistics solutions.',
        'opportunities' => [
            'Fleet Expansion Program',
            'Warehouse Development Projects',
            'Technology Infrastructure',
            'International Route Development'
        ],
        'min_investment' => '$50,000',
        'expected_roi' => '15-25%'
    ],
    'agric_exports' => [
        'title' => 'Agricultural Export Investment',
        'description' => 'Invest in sustainable agriculture and global food security initiatives.',
        'opportunities' => [
            'Organic Farm Development',
            'Processing Facility Expansion',
            'Export Market Development',
            'Sustainable Packaging Solutions'
        ],
        'min_investment' => '$25,000',
        'expected_roi' => '12-20%'
    ],
    'waste_to_health' => [
        'title' => 'Waste-to-Health Investment',
        'description' => 'Transform waste into valuable health products and environmental solutions.',
        'opportunities' => [
            'Recycling Technology Development',
            'Health Product Manufacturing',
            'Community Health Programs',
            'Environmental Restoration Projects'
        ],
        'min_investment' => '$30,000',
        'expected_roi' => '18-28%'
    ],
    'vibes_cuisine' => [
        'title' => 'Culinary Venture Investment',
        'description' => 'Expand authentic Nigerian cuisine and cultural experiences globally.',
        'opportunities' => [
            'Restaurant Chain Expansion',
            'Catering Service Development',
            'Food Product Line',
            'Cultural Event Management'
        ],
        'min_investment' => '$20,000',
        'expected_roi' => '20-35%'
    ]
];

$current_opportunity = $investment_opportunities[$business_area] ?? $investment_opportunities['logistics'];
?>

<section class="investor-opportunities">
    <div class="container">
        <div class="investor-header">
            <h2 class="section-title"><?php echo $current_opportunity['title']; ?></h2>
            <p class="section-subtitle"><?php echo $current_opportunity['description']; ?></p>
        </div>
        
        <div class="investment-grid">
            <div class="investment-info">
                <div class="investment-highlights">
                    <h3>Investment Highlights</h3>
                    <ul class="opportunity-list">
                        <?php foreach ($current_opportunity['opportunities'] as $opportunity): ?>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $opportunity; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="investment-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $current_opportunity['min_investment']; ?></div>
                        <div class="stat-label">Minimum Investment</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $current_opportunity['expected_roi']; ?></div>
                        <div class="stat-label">Expected ROI</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">3-5 Years</div>
                        <div class="stat-label">Investment Term</div>
                    </div>
                </div>
            </div>
            
            <div class="investor-form">
                <h3>Join Us as an Investor</h3>
                <form class="investment-form" action="process-investor.php" method="POST">
                    <input type="hidden" name="business_area" value="<?php echo $business_area; ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="investor_name" placeholder="Full Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="investor_email" placeholder="Email Address" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <input type="tel" name="investor_phone" placeholder="Phone Number" required>
                        </div>
                        <div class="form-group">
                            <select name="investment_range" required>
                                <option value="">Investment Range</option>
                                <option value="25k-50k">$25,000 - $50,000</option>
                                <option value="50k-100k">$50,000 - $100,000</option>
                                <option value="100k-250k">$100,000 - $250,000</option>
                                <option value="250k-500k">$250,000 - $500,000</option>
                                <option value="500k+">$500,000+</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <select name="investor_type" required>
                            <option value="">Investor Type</option>
                            <option value="individual">Individual Investor</option>
                            <option value="institutional">Institutional Investor</option>
                            <option value="venture_capital">Venture Capital</option>
                            <option value="private_equity">Private Equity</option>
                            <option value="angel">Angel Investor</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="investment_interest" placeholder="Tell us about your investment interests and goals..." rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="accredited_investor" value="yes" required>
                            <span class="checkmark"></span>
                            I confirm that I am an accredited investor
                        </label>
                    </div>
                    
                    <button type="submit" class="submit-btn investor-btn">
                        <span>Submit Investment Interest</span>
                        <i class="fas fa-handshake"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>