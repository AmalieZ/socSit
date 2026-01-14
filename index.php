<?php

echo '<!DOCTYPE html>';
echo '<html lang="cs">';
echo '<head>';
echo '  <meta charset="UTF-8">';
echo '  <title>Social Network - Admin UI</title>';
echo '  
  <style>
  
  * {
  box-sizing: border-box;
  font-family: Segoe UI, Tahoma ,Arial, sans-serif;
  }
  
  body {
  margin: 0;
  padding: 40px;
  background: #f4f6fb;
  color: #333333;
  }
  
  h1 {
  text-align: center;
  margin-bottom: 40px;
  font-size: 32px;
  color: #1f2937;
  }
  
  .form-box {
  margin-bottom: 20px;
  font-size: 22px;
  color: #0b0563;
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 10px;
  }
  
  label {
  display: block;
  margin-bottom: 6px;
  font-size: 14px;
  font-weight: 600;
  color: #374151;
  }
  
  input, textarea {
  width: 100%;
  padding: 11px 14px;
  margin-bottom: 16px;
  border-radius: 8px;
  border: 1px solid #d1d5db;
  font-size: 14px;
  transition: border 0.2s, box-shadow 0.2s;
  }
  
  textarea {
  resize: vertical;
  min-height: 80px;
  }
  
  input:focus {
  outline: none;
  border-color: #0b0563;
  box-shadow: 0 0 0 3px rgb(17,13,80);
  }
  
  button {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #0b0563, #181dd8);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.15s, box-shadow 0.15s, background 0.2s;
  }
  
  button:hover {
  background: linear-gradient(135deg, #0b0563, #181dd8);
  box-shadow: 0 6px 18px rgb(66,123,232);
  }
  
  button:active {
  transform: scale(0.97);
  }
  
  @media (max-width: 600px) {
  body {
  padding: 20px;
  }
  
  .form-box {
    padding: 20px;
    }
  }
    
  </style>';
echo '</head>';
echo '<body>';

echo '<h1>Administrace Sociální Sítě</h1>';

echo '<div class="form-box">
  <h2>Přidat uživatele</h2>
  <form method="POST" action="add_user.php">
    <label>Username</label>
    <input name="username" required>

    <label>Email</label>
    <input name="email" required>

    <label>Bio</label>
    <textarea name="bio"></textarea>

    <label>Profilový obrázek (URL)</label>
    <input name="profile_picture">

    <label>Heslo</label>
    <input type="password" name="password" required>

    <button type="submit">Vytvořit uživatele</button>
  </form>
</div>';

echo '<div class="form-box">
  <h2>Přidat příspěvek</h2>
  <form method="POST" action="add_post.php">
    <label>ID uživatele (autor)</label>
    <input name="userID" required>

    <label>Obsah</label>
    <textarea name="content"></textarea>

    <label>Obrázek (URL)</label>
    <input name="image">

    <button type="submit">Přidat post</button>
  </form>
</div>';

echo '<div class="form-box">
  <h2>Přidat komentář</h2>
  <form method="POST" action="add_comment.php">
    <label>ID příspěvku</label>
    <input name="postID" required>

    <label>ID uživatele</label>
    <input name="userID" required>

    <label>Text komentáře</label>
    <textarea name="text" required></textarea>

    <button type="submit">Odeslat komentář</button>
  </form>
</div>';

echo '<div class="form-box">
  <h2>Přidat follow</h2>
  <form method="POST" action="add_follow.php">
    <label>ID followera</label>
    <input name="followerID" required>

    <label>ID sledovaného</label>
    <input name="followID" required>

    <button type="submit">Follow</button>
  </form>
</div>';

echo '<div class="form-box">
  <h2>Upravit uživatele</h2>
  <form method="POST" action="update_user.php">
    <label>ID uživatele</label>
    <input name="userID" required>

    <label>Nový email</label>
    <input name="email">

    <label>Nové bio</label>
    <textarea name="bio"></textarea>

    <label>Nový profilový obrázek (URL)</label>
    <input name="profile_picture">

    <button type="submit">Upravit</button>
  </form>
</div>';

echo '</body>';
echo '</html>';

