@echo off
cd /d "%~dp0"
echo Committing changes...
git commit -m "Initial commit: Nuzla's Portfolio website"
echo.
echo Checking for remote repository...
git remote -v
echo.
echo Please add a remote repository before pushing.
echo Example: git remote add origin https://github.com/yourusername/your-repo.git
echo Then run: git push -u origin main
pause

