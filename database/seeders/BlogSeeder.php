<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blog::create([
            'title' => 'Benefits of Makhana: India\'s Superfood Gaining Global Recognition',
            'slug' => 'benefits-of-makhana-superfood',
            'excerpt' => 'Makhana, also known as Fox Nuts or Gorgon Nuts, is a unique aquatic plant seed gaining global recognition. India produces over 90% of the world\'s makhana.',
            'content' => '<p>Makhana, also known as Fox Nuts or Gorgon Nuts, is a unique aquatic plant seed that has been consumed in Asia for centuries. In recent years, this traditional superfood has gained significant global recognition as health-conscious consumers worldwide seek nutritious plant-based snacking options. India, particularly Bihar, produces over 90% of the world\'s makhana, making it a crucial agricultural export commodity.</p>

<h2>What Makes Makhana Special?</h2>
<p>Makhana is the seed of the lotus plant that grows in water bodies across Asia. Unlike many snack options, makhana is naturally gluten-free, low in calories, and high in essential nutrients. The seed has a unique light, puffy texture that makes it perfect for both sweet and savory preparations.</p>

<h2>Nutritional Benefits</h2>
<p>Makhana is packed with essential nutrients that make it an ideal superfood:</p>
<ul>
<li><strong>High in Antioxidants:</strong> Contains polyphenols that help reduce inflammation and protect against chronic diseases</li>
<li><strong>Low Glycemic Index:</strong> Helps regulate blood sugar levels, making it suitable for diabetics</li>
<li><strong>Rich in Protein:</strong> Contains amino acids essential for muscle development and repair</li>
<li><strong>High in Fiber:</strong> Supports digestive health and promotes satiety</li>
<li><strong>Mineral-Rich:</strong> Contains magnesium, iron, and phosphorus for bone health and energy</li>
</ul>

<h2>Global Market Demand</h2>
<p>The international market for makhana has expanded significantly over the past decade. Major importing countries include USA, United Kingdom, Australia, Canada, and several European nations. Health food stores, organic markets, and online retailers worldwide now stock makhana products, indicating strong consumer demand.</p>',
            'image' => 'https://images.unsplash.com/photo-1604514628550-37477afdf4e3?w=900&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1604514628550-37477afdf4e3?w=900&q=80',
            'category' => 'products',
            'author' => 'Raj Kumar',
            'author_bio' => 'Agricultural Export Specialist | BRP International',
            'read_time' => 5,
            'views' => 2450,
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);

        Blog::create([
            'title' => 'Health Benefits of Green Vegetables for Export',
            'slug' => 'health-benefits-green-vegetables',
            'excerpt' => 'Green vegetables are nutritional powerhouses ideal for export markets. Learn about their health benefits and export opportunities.',
            'content' => '<p>Green vegetables are among the most nutritious foods available, packed with vitamins, minerals, and antioxidants. They are essential for maintaining good health and preventing chronic diseases.</p>

<h2>Key Health Benefits</h2>
<p>Green vegetables like spinach, broccoli, and lettuce contain high levels of vitamins A, C, and K, which are essential for immune function, bone health, and vision.</p>',
            'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=900&q=80',
            'category' => 'health',
            'author' => 'Priya Singh',
            'author_bio' => 'Nutritionist | BRP International',
            'read_time' => 4,
            'views' => 1850,
            'is_published' => true,
            'published_at' => now()->subDays(8),
        ]);

        Blog::create([
            'title' => 'Export Quality Standards for Agricultural Products',
            'slug' => 'export-quality-standards-agricultural',
            'excerpt' => 'Understanding and meeting international export standards is crucial for agricultural success. Discover key certification requirements.',
            'content' => '<p>Export quality standards ensure that agricultural products meet international safety and quality requirements. These standards are set by various organizations and differ by country and product type.</p>

<h2>Major Certification Standards</h2>
<p>Key certifications include FSSAI (Food Safety and Standards Authority of India), APEDA (Agricultural and Processed Food Products Export Development Authority), and ISO standards.</p>',
            'image' => 'https://images.unsplash.com/photo-1567427181402-716f8fef4778?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1567427181402-716f8fef4778?w=900&q=80',
            'category' => 'export',
            'author' => 'Amit Patel',
            'author_bio' => 'Quality Assurance Manager | BRP International',
            'read_time' => 6,
            'views' => 1620,
            'is_published' => true,
            'published_at' => now()->subDays(10),
        ]);

        Blog::create([
            'title' => 'Organic Farming: Benefits and Future of Agriculture',
            'slug' => 'organic-farming-benefits-future',
            'excerpt' => 'Understand the shift towards organic farming practices and their impact on agricultural exports. Learn about certification and premium pricing opportunities.',
            'content' => '<p>Organic farming represents a fundamental shift in how we produce food. By eliminating synthetic pesticides and fertilizers, organic farming maintains soil health while producing nutritious crops.</p>

<h2>Benefits of Organic Farming</h2>
<p>Organic products command premium prices in international markets. Consumers are willing to pay more for products that are environmentally sustainable and free from harmful chemicals.</p>',
            'image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad576?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad576?w=900&q=80',
            'category' => 'products',
            'author' => 'Amit Patel',
            'author_bio' => 'Quality Assurance Manager | BRP International',
            'read_time' => 5,
            'views' => 1945,
            'is_published' => true,
            'published_at' => now()->subDays(15),
        ]);

        Blog::create([
            'title' => 'Global Demand for Indian Fruits: Market Analysis 2025',
            'slug' => 'global-demand-indian-fruits-2025',
            'excerpt' => 'Analyze the rising global demand for Indian fruits like bananas, grapes, and citrus. Discover key importing countries and price trends.',
            'content' => '<p>Indian fruits have gained significant recognition in international markets due to their quality, taste, and nutritional value. The global demand for Indian fruits is at an all-time high.</p>

<h2>Key Export Markets</h2>
<p>Major importing countries include Middle East, Southeast Asia, Europe, and North America. Annual exports are growing at a rate of 15-20% per year.</p>',
            'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=900&q=80',
            'category' => 'market',
            'author' => 'Raj Kumar',
            'author_bio' => 'Agricultural Export Specialist | BRP International',
            'read_time' => 7,
            'views' => 2120,
            'is_published' => true,
            'published_at' => now()->subDays(18),
        ]);

        Blog::create([
            'title' => 'Sustainable Packaging Solutions for Agricultural Exports',
            'slug' => 'sustainable-packaging-agricultural-exports',
            'excerpt' => 'Deep dive into eco-friendly packaging innovations for agricultural products. Learn how sustainable packaging enhances brand value.',
            'content' => '<p>Sustainable packaging is becoming increasingly important in the agricultural export industry. It not only protects the environment but also enhances brand value and reduces costs.</p>

<h2>Eco-Friendly Materials</h2>
<p>Modern packaging solutions use biodegradable materials, recyclable plastics, and minimalist design to reduce environmental impact while maintaining product protection.</p>',
            'image' => 'https://images.unsplash.com/photo-1578500494198-246f612d03b3?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1578500494198-246f612d03b3?w=900&q=80',
            'category' => 'export',
            'author' => 'Priya Singh',
            'author_bio' => 'Sustainability Expert | BRP International',
            'read_time' => 6,
            'views' => 1475,
            'is_published' => true,
            'published_at' => now()->subDays(20),
        ]);

        Blog::create([
            'title' => 'Food Safety Standards for International Markets',
            'slug' => 'food-safety-standards-international',
            'excerpt' => 'Essential guide to meeting international food safety standards. Understand HACCP principles and traceability requirements.',
            'content' => '<p>Food safety standards are critical for agricultural exports. Understanding and implementing proper protocols ensures product safety and maintains market access.</p>

<h2>HACCP Principles</h2>
<p>Hazard Analysis Critical Control Point (HACCP) is a systematic approach to food safety that identifies and controls potential hazards throughout the production process.</p>',
            'image' => 'https://images.unsplash.com/photo-1567427181402-716f8fef4778?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1567427181402-716f8fef4778?w=900&q=80',
            'category' => 'health',
            'author' => 'Amit Patel',
            'author_bio' => 'Quality Assurance Manager | BRP International',
            'read_time' => 7,
            'views' => 1890,
            'is_published' => true,
            'published_at' => now()->subDays(25),
        ]);

        Blog::create([
            'title' => 'Understanding International Trade Regulations for Agricultural Products',
            'slug' => 'international-trade-regulations-agriculture',
            'excerpt' => 'Navigate the complex world of international trade regulations. Learn about tariffs, quotas, and compliance requirements.',
            'content' => '<p>International agricultural trade is governed by complex regulations and agreements. Understanding these regulations is essential for successful exports.</p>

<h2>WTO Agreements</h2>
<p>The World Trade Organization (WTO) oversees international agricultural trade through various agreements that aim to create a fair trading environment.</p>',
            'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&q=80',
            'featured_image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&q=80',
            'category' => 'market',
            'author' => 'Raj Kumar',
            'author_bio' => 'Agricultural Export Specialist | BRP International',
            'read_time' => 8,
            'views' => 1625,
            'is_published' => true,
            'published_at' => now()->subDays(30),
        ]);
    }
}
