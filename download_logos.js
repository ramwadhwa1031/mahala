const fs = require('fs');
const https = require('https');
const path = require('path');

const brands = [
    { name: "Gelato Vinto", slug: "gelato-vinto", domain: "gelatovinto.com" },
    { name: "Moti Mahal Delux", slug: "moti-mahal", domain: "motimahal.in" },
    { name: "Chicago Pizza", slug: "chicago-pizza", domain: "chicagopizza.in" },
    { name: "Fat Tiger", slug: "fat-tiger", domain: "fattiger.in" },
    { name: "The Belgian Waffle Co", slug: "belgian-xpress-waffle", domain: "thebelgianwaffle.co" },
    { name: "Pizza Studio", slug: "pizza-studio", domain: "pizzastudiocanada.com" },
    { name: "Old Delhi", slug: "old-delhi", domain: "olddelhifoods.com" },
    { name: "Dimsum Box", slug: "dimsum-box", domain: "dimsumbox.in" },
    { name: "Juice Guys", slug: "juice-guys", domain: "juiceguys.com" }
];

const download = (url, dest) => {
    return new Promise((resolve, reject) => {
        const file = fs.createWriteStream(dest);
        https.get(url, (response) => {
            if (response.statusCode >= 300 && response.statusCode < 400 && response.headers.location) {
                download(response.headers.location, dest).then(resolve).catch(reject);
            } else if (response.statusCode !== 200) {
                fs.unlink(dest, () => {});
                reject(new Error(`Status ${response.statusCode}`));
            } else {
                response.pipe(file);
                file.on('finish', () => resolve());
            }
        }).on('error', err => reject(err));
    });
};

const run = async () => {
    for (const b of brands) {
        const url = `https://logo.clearbit.com/${b.domain}`;
        const dest = path.join(__dirname, 'assets', 'images', 'brands', `${b.slug}.png`);
        try {
            await download(url, dest);
            console.log(`Downloaded ${b.name} -> ${b.slug}.png`);
        } catch (e) {
            console.error(`Failed ${b.name}: ${e.message}`);
        }
    }
};

run();
