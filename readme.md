# create README and .gitignore
echo "# UNI-Staff System" > README.md
cat > .gitignore <<'EOF'
# PHP / general
/vendor/
/node_modules/
.env
*.env
.env.local
*.sqlite
*.sql
*.sql.gz
.DS_Store
*.log
/uploads/
/uploads/*
/tmp/
/cache/
/.idea/
/.vscode/
composer.lock
npm-debug.log
yarn-error.log
EOF
