const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch({ headless: false });
  const page = await browser.newPage();

  try {
    console.log('🌐 Opening homepage...');
    await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle' });
    
    console.log('⏳ Waiting for page to load...');
    await page.waitForTimeout(2000);
    
    console.log('🔍 Looking for product links...');
    const productLinks = await page.$$eval('a[href*="/products/"]', links => 
      links.map(l => ({ href: l.href, text: l.textContent })).slice(0, 10)
    );
    
    console.log('📦 Found product links:');
    productLinks.forEach((link, i) => {
      console.log(`  ${i + 1}. ${link.text.trim()} - ${link.href}`);
    });
    
    if (productLinks.length > 0) {
      console.log(`\n🔗 Visiting first product: ${productLinks[0].href}`);
      await page.goto(productLinks[0].href, { waitUntil: 'networkidle' });
      
      await page.waitForTimeout(2000);
      
      console.log('🎥 Looking for video thumbnails...');
      const videoThumbnails = await page.$$('.product-video-thumbnail');
      console.log(`✅ Found ${videoThumbnails.length} video thumbnails`);
      
      if (videoThumbnails.length > 0) {
        console.log('\n🖱️  Clicking first video thumbnail...');
        await videoThumbnails[0].click();
        
        console.log('⏳ Waiting for sticky player to appear...');
        await page.waitForTimeout(1500);
        
        const stickyPlayer = await page.$('#stickyVideoPlayer');
        if (stickyPlayer) {
          const isVisible = await stickyPlayer.evaluate(el => el.style.display !== 'none');
          console.log(`✅ Sticky player visible: ${isVisible}`);
          
          const videoStatus = await page.evaluate(() => {
            const iframe = document.querySelector('#stickyVideoPlayer iframe');
            const video = document.querySelector('#stickyVideoPlayer video');
            if (iframe) {
              const src = iframe.src;
              return `✅ Video iframe loaded - src: ${src.substring(0, 100)}...`;
            }
            if (video) {
              return `✅ HTML5 video - paused: ${video.paused}, currentTime: ${video.currentTime}`;
            }
            return '❌ No player found';
          });
          console.log('📊 ' + videoStatus);
          
          console.log('\n⏳ Waiting 4 seconds to verify autoplay and playback...');
          await page.waitForTimeout(4000);
          
          const playbackStatus = await page.evaluate(() => {
            const video = document.querySelector('#stickyVideoPlayer video');
            const iframe = document.querySelector('#stickyVideoPlayer iframe');
            if (video) {
              return {
                type: 'HTML5 Video',
                paused: video.paused,
                currentTime: video.currentTime,
                duration: video.duration,
                muted: video.muted
              };
            } else if (iframe) {
              return {
                type: 'Embedded iframe (YouTube/Vimeo)',
                src: iframe.src.substring(0, 80),
                autoplay: iframe.src.includes('autoplay=1')
              };
            }
            return { type: 'none' };
          });
          
          console.log('\n📊 Playback Status:');
          console.log(JSON.stringify(playbackStatus, null, 2));
          
          if (playbackStatus.type === 'HTML5 Video') {
            if (!playbackStatus.paused && playbackStatus.currentTime > 0) {
              console.log('\n✅✅✅ SUCCESS! Video is AUTOPLAYING! ✅✅✅');
            } else {
              console.log('\n❌ Video is not playing (autoplay may have failed)');
            }
          } else if (playbackStatus.type.includes('Embedded')) {
            if (playbackStatus.autoplay) {
              console.log('\n✅✅✅ SUCCESS! Embedded video has AUTOPLAY enabled! ✅✅✅');
            } else {
              console.log('\n⚠️  Embedded video does not have autoplay in URL');
            }
          }
          
          console.log('\n🎬 Testing modal expansion...');
          console.log('🖱️  Clicking sticky player to expand to modal...');
          await page.click('#stickyVideoPlayer');
          
          await page.waitForTimeout(1500);
          
          const modal = await page.$('#productVideoModal');
          if (modal) {
            const modalActive = await modal.evaluate(el => el.classList.contains('active'));
            console.log(`✅ Modal opened/active: ${modalActive}`);
            
            if (modalActive) {
              const modalContent = await page.evaluate(() => {
                const iframe = document.querySelector('#productVideoModal iframe');
                const video = document.querySelector('#productVideoModal video');
                if (iframe) return 'Embedded player in modal';
                if (video) return `HTML5 video - paused: ${video.paused}`;
                return 'Unknown content';
              });
              console.log(`📊 Modal content: ${modalContent}`);
              console.log('\n✅✅✅ SUCCESS! Modal expansion WORKING! ✅✅✅');
            }
          }
        }
      } else {
        console.log('❌ No video thumbnails found on product page');
      }
    }
    
    console.log('\n✅ Test completed!');
    
  } catch (error) {
    console.error('❌ Error during test:', error.message);
  } finally {
    console.log('\n⏳ Keeping browser open for 5 seconds...');
    await page.waitForTimeout(5000);
    await browser.close();
    console.log('🔒 Browser closed');
  }
})();
