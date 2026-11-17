#!/usr/bin/env python3
"""
StaffHR - CodeCanyon Distribution Packaging Script
Developed by Islam Turfent (https://github.com/islamturfent)

Usage:
    python package.py
"""

import os
import shutil
import zipfile
import sys

PROJECT_ROOT = os.path.dirname(os.path.abspath(__file__))
DIST_DIR = os.path.join(PROJECT_ROOT, 'dist')
BUILD_DIR = os.path.join(DIST_DIR, 'build')
ZIP_OUTPUT = os.path.join(DIST_DIR, 'StaffHR_v1.0.0_codecanyon.zip')

EXCLUDE_DIRS = {
    '.git',
    '.gemini',
    'dist',
    'build',
    '__pycache__',
    'scratch',
    '.idea',
    '.vscode',
    'Documentation',
}

EXCLUDE_FILES = {
    'package.py',
    'update_routes.py',
    'update_auth.py',
    'update_settings_ctrl.py',
    'update_settings_view.py',
    'update_lang.py',
    'update_db_alias.py',
    'update_auth_db.py',
    'update_sidebar.py',
    'update_settings_controller.py',
    'update_settings_index.py',
    'build_users_view.py',
    'test_password_reset.php',
    'test_subnav_verify.php',
    'test_checks.php',
    'test_sidebar_verify.php',
    'http_test.py',
    '.DS_Store',
    'Thumbs.db',
    'desktop.ini',
    'Readme.txt',
    'Licensing.txt',
    '.gitignore',
}

def clean_build():
    if os.path.exists(DIST_DIR):
        print(f"[*] Cleaning previous dist folder: {DIST_DIR}")
        shutil.rmtree(DIST_DIR)
    os.makedirs(BUILD_DIR, exist_ok=True)

def copy_upload_files():
    upload_target = os.path.join(BUILD_DIR, 'Upload')
    os.makedirs(upload_target, exist_ok=True)
    print(f"[*] Assembling Upload/ folder for buyer installation...")

    for root, dirs, files in os.walk(PROJECT_ROOT):
        # Filter directories in-place
        dirs[:] = [d for d in dirs if d not in EXCLUDE_DIRS]

        rel_path = os.path.relpath(root, PROJECT_ROOT)
        if rel_path == '.':
            target_sub = upload_target
        else:
            target_sub = os.path.join(upload_target, rel_path)
            os.makedirs(target_sub, exist_ok=True)

        for f in files:
            if f in EXCLUDE_FILES:
                continue
            if f.endswith('.log') and 'storage' in rel_path:
                continue
            if f == 'installed' and 'storage' in rel_path:
                continue # Strip installation lock so installer launches on buyer server!

            src_file = os.path.join(root, f)
            dest_file = os.path.join(target_sub, f)
            shutil.copy2(src_file, dest_file)

    # Ensure empty .gitkeep in storage subdirs
    for req_dir in ['storage/logs', 'storage/cache', 'public/uploads/documents']:
        target_dir = os.path.join(upload_target, req_dir.replace('/', os.sep))
        os.makedirs(target_dir, exist_ok=True)
        keep_file = os.path.join(target_dir, '.gitkeep')
        if not os.path.exists(keep_file):
            with open(keep_file, 'w') as kf:
                kf.write('')

    print("[+] Upload/ directory packaged successfully.")

def copy_documentation_and_extras():
    print(f"[*] Packaging Documentation and Reference Database...")
    doc_target = os.path.join(BUILD_DIR, 'Documentation')
    os.makedirs(doc_target, exist_ok=True)
    doc_src = os.path.join(PROJECT_ROOT, 'Documentation', 'index.html')
    if os.path.exists(doc_src):
        shutil.copy2(doc_src, os.path.join(doc_target, 'index.html'))

    # Database folder with install.sql
    db_target = os.path.join(BUILD_DIR, 'Database')
    os.makedirs(db_target, exist_ok=True)
    schema_src = os.path.join(PROJECT_ROOT, 'database', 'schema.sql')
    if os.path.exists(schema_src):
        shutil.copy2(schema_src, os.path.join(db_target, 'install.sql'))

    # Readme & Licensing
    for extra in ['Readme.txt', 'Licensing.txt']:
        src = os.path.join(PROJECT_ROOT, extra)
        if os.path.exists(src):
            shutil.copy2(src, os.path.join(BUILD_DIR, extra))

    print("[+] Documentation, Database, and License files copied.")

def make_zip():
    print(f"[*] Compressing final CodeCanyon release ZIP: {ZIP_OUTPUT}")
    with zipfile.ZipFile(ZIP_OUTPUT, 'w', zipfile.ZIP_DEFLATED) as zipf:
        for root, _, files in os.walk(BUILD_DIR):
            for file in files:
                file_path = os.path.join(root, file)
                archive_name = os.path.relpath(file_path, BUILD_DIR)
                zipf.write(file_path, archive_name)

    size_mb = os.path.getsize(ZIP_OUTPUT) / (1024 * 1024)
    print(f"\n========================================================")
    print(f"SUCCESS! CodeCanyon Release ZIP Created: {ZIP_OUTPUT}")
    print(f"Archive Size: {size_mb:.2f} MB")
    print(f"Ready for submission to CodeCanyon (Envato Market)!")
    print(f"========================================================\n")

if __name__ == '__main__':
    clean_build()
    copy_upload_files()
    copy_documentation_and_extras()
    make_zip()
