const axios = require('axios');
const puppeteer = require('puppeteer');

const API_URL = 'http://127.0.0.1:8000/api/quotes';

async function scrapeQuotes() {
    console.log('Launching browser...');
    const browser = await puppeteer.launch({ headless: "new" });
    const page = await browser.newPage();

    console.log('Navigating to https://quotes.toscrape.com/ ...');
    await page.goto('https://quotes.toscrape.com/', { waitUntil: 'domcontentloaded' });

    console.log('Extracting quotes...');
    const quotes = await page.evaluate(() => {
        const quoteElements = document.querySelectorAll('.quote');
        const data = [];

        quoteElements.forEach((el) => {
            const text = el.querySelector('.text').innerText.replace('“', '').replace('”', '');
            const author = el.querySelector('.author').innerText;
            data.push({ quote: text, author: author });
        });

        return data;
    });

    console.log(`Successfully extracted ${quotes.length} quotes.`);
    
    console.log('Sending data to API...');
    try {
        const response = await axios.post(API_URL, { quotes: quotes });
        console.log('API Response:', response.data);
    } catch (error) {
        console.error('Error sending data to API:', error.message);
    }


    await browser.close();
    return quotes;
}

scrapeQuotes().catch(err => {
    console.error('Error during scraping:', err);
    process.exit(1);
});

