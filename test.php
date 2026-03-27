<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horizon Prestige | Réservation</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a; /* Dark background semi-noir */
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                              url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }

        .container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            perspective: 1000px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            animation: fadeIn 1.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: rotateX(-10deg) translateY(30px); }
            to { opacity: 1; transform: rotateX(0) translateY(0); }
        }

        .header { text-align: center; margin-bottom: 30px; }
        
        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            letter-spacing: 5px;
            color: #d4af37; /* Metallic Gold */
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .header p { font-size: 12px; color: #aaa; letter-spacing: 2px; }

        .input-group { margin-bottom: 20px; position: relative; }
        
        label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            color: #d4af37;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 12px 15px;
            color: white;
            font-size: 14px;
            transition: 0.4s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.05);
        }

        .btn-reserve {
            width: 100%;
            padding: 15px;
            background: transparent;
            border: 1.5px solid #d4af37;
            color: #d4af37;
            border-radius: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.5s;
            margin-top: 10px;
        }

        .btn-reserve:hover {
            background: #d4af37;
            color: black;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        /* Music Bar Animation */
        .music-waves {
            display: flex;
            justify-content: center;
            gap: 3px;
            margin-top: 20px;
        }
        .bar {
            width: 3px;
            height: 15px;
            background: #d4af37;
            animation: bounce 1s ease-in-out infinite;
        }
        .bar:nth-child(2) { animation-delay: 0.2s; }
        .bar:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 100% { height: 5px; }
            50% { height: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="glass-card">
        <div class="header">
            <h1>Horizon</h1>
            <p>Boutique Hotel & Spa</p>
        </div>

        <form action="process.php" method="POST">
            <div class="input-group">
                <label>Nom de l'hôte</label>
                <input type="text" name="client_name" placeholder="M. / Mme. Nom" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="input-group" style="flex: 1;">
                    <label>Arrivée</label>
                    <input type="date" name="check_in" required>
                </div>
                <div class="input-group" style="flex: 1;">
                    <label>Départ</label>
                    <input type="date" name="check_out" required>
                </div>
            </div>

            <div class="input-group">
                <label>Type d'Hébergement</label>
                <select name="room_type">
                    <option value="Executive">Suite Executive</option>
                    <option value="Presidential">Suite Présidentielle</option>
                    <option value="Penthouse">Penthouse Panorama</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn-reserve">Confirmer l'éxpérience</button>
        </form>

        <div class="music-waves">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
            <span style="font-size: 10px; color: #666; margin-left: 10px;">VIBE: VELVET AFTERNOON</span>
        </div>
    </div>
</div>

</body>
</html>