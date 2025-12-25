#!/bin/bash

echo "========================================"
echo "Aogiri Security - Installation Script"
echo "========================================"
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo -e "${RED}ERROR: Composer is not installed!${NC}"
    echo "Please install Composer from https://getcomposer.org/"
    exit 1
fi

# Check if npm is installed
if ! command -v npm &> /dev/null; then
    echo -e "${RED}ERROR: npm is not installed!${NC}"
    echo "Please install Node.js and npm from https://nodejs.org/"
    exit 1
fi

echo -e "${GREEN}[1/4] Installing Backend Dependencies...${NC}"
cd aogiri-tree-backend
composer install
if [ $? -ne 0 ]; then
    echo -e "${RED}ERROR: Composer install failed!${NC}"
    exit 1
fi

echo ""
echo -e "${GREEN}[2/4] Setting up Backend Environment...${NC}"
if [ ! -f .env ]; then
    cp .env.example .env
    echo -e "${YELLOW}.env file created${NC}"
else
    echo -e "${YELLOW}.env file already exists${NC}"
fi

echo ""
echo -e "${GREEN}[3/4] Installing Frontend Dependencies...${NC}"
cd ../aogiri-frontend
npm install
if [ $? -ne 0 ]; then
    echo -e "${RED}ERROR: npm install failed!${NC}"
    exit 1
fi

echo ""
echo -e "${GREEN}[4/4] Installation Complete!${NC}"
echo ""
echo "========================================"
echo "Next Steps:"
echo "========================================"
echo "1. Configure database in aogiri-tree-backend/.env"
echo "2. Run: cd aogiri-tree-backend"
echo "3. Run: php artisan key:generate"
echo "4. Run: php artisan jwt:secret"
echo "5. Run: php artisan migrate"
echo "6. Run: php artisan storage:link"
echo "7. Run: php artisan serve"
echo ""
echo "In another terminal:"
echo "8. Run: cd aogiri-frontend"
echo "9. Run: npm start"
echo ""
echo "See SETUP.md for detailed instructions"
echo "========================================"
