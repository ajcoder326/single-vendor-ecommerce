import { chromium } from 'playwright';

async function testVideoAutoplay() {
    const browser = await chromium.launch({ headless: false });
    const page = await browser.newPage();
    
    try {
        console.log('🌐 Opening homepage...');
        await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle' });
        
        console.log('✓ Homepage loaded');
        
        // Click first product link
        const productLink = await page.locator('a[href*="/products/"]').first();
        if (productLink) {
            console.log('🔗 Clicking product link...');
            await productLink.click();
            await page.waitForLoadState('networkidle');
            console.log('✓ Product page loaded');
            
            // Wait a moment for page to settle
            await page.waitForTimeout(2000);
            
            // Check for sticky video player
            const stickyPlayer = await page.locator('#stickyVideoPlayer');
            const isVisible = await stickyPlayer.isVisible().catch(() => false);
            
            if (isVisible) {
                console.log('\n✓ Sticky video player is VISIBLE');
                
                // Get content
                const stickyContent = await page.locator('#stickyVideoContent');
                
                // Check for iframe (YouTube/Vimeo)
                const iframeCount = await stickyContent.locator('iframe').count();
                if (iframeCount > 0) {
                    const src = await stickyContent.locator('iframe').first().getAttribute('src');
                    console.log(`✓ YouTube/Vimeo iframe found`);
                    console.log(`  Source: ${src}`);
                    
                    if (src.includes('autoplay=1')) {
                        console.log(`  ✓ AUTOPLAY=1 detected`);
                    }
                }
                
                // Check for video element (direct URLs)
                const videoCount = await stickyContent.locator('video').count();
                if (videoCount > 0) {
                    const autoplay = await stickyContent.locator('video').first().getAttribute('autoplay');
                    console.log(`✓ HTML5 video element found`);
                    console.log(`  Autoplay attribute: ${autoplay}`);
                }
                
                // Now test clicking the sticky player
                console.log('\n📺 Clicking sticky player to expand to modal...');
                await stickyPlayer.click();
                await page.waitForTimeout(1500);
                
                // Check if modal is visible
                const modal = await page.locator('#productVideoModal.active');
                const modalVisible = await modal.isVisible().catch(() => false);
                
                if (modalVisible) {
                    console.log('✓ Modal is VISIBLE and expanded');
                    
                    const modalContent = await page.locator('#videoModalBody');
                    const modalIframeCount = await modalContent.locator('iframe').count();
                    const modalVideoCount = await modalContent.locator('video').count();
                    
                    if (modalIframeCount > 0) {
                        console.log('✓ Modal contains iframe video player');
                    }
                    if (modalVideoCount > 0) {
                        console.log('✓ Modal contains HTML5 video player');
                    }
                } else {
                    console.log('⚠ Modal did not open');
                }
                
            } else {
                console.log('⚠ Sticky video player not found on this product');
            }
            
        } else {
            console.log('⚠ No product links found');
        }
        
        console.log('\n=== TEST COMPLETE ===\n');
        
    } catch (error) {
        console.error('Error during test:', error);
    } finally {
        console.log('Closing browser in 5 seconds...');
        await page.waitForTimeout(5000);
        await browser.close();
    }
}

testVideoAutoplay();
