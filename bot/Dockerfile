# Official Puppeteer image ships a working Chrome + all its system deps, which
# is the reliable way to run headless Chrome in a container.
FROM ghcr.io/puppeteer/puppeteer:23.11.1

# The image already ships a Chrome matching this puppeteer version in puppeteer's
# cache dir, so skip the download and let puppeteer locate the cached browser
# itself (do NOT hard-code an executablePath — the image has no /usr/bin/google-chrome).
ENV PUPPETEER_SKIP_CHROMIUM_DOWNLOAD=true

WORKDIR /home/pptruser/app
COPY package.json ./
RUN npm install --omit=dev
COPY bot.js ./
CMD ["node", "bot.js"]
