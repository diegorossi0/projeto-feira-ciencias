<button {{ $attributes->merge(['class' => 'btn btn-light btn-ai-beam']) }} 
        type="button" 
        style="position: relative; overflow: hidden; border: none !important; background: white !important; padding: 4px 15px; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; z-index: 1; height: 100%; border-radius: 0 50px 50px 0 !important; margin-left: -1px;">
    
    <img src="{{ asset('projetai/assets/logo_ai.png') }}" 
         alt="LabStock AI" 
         style="height: 20px; width: auto; object-fit: contain; vertical-align: middle; position: relative; z-index: 3;">

    <span style="font-weight: 600; color: #333; font-size: 14px; position: relative; z-index: 3;">LabStock AI</span>

    <style>
        .btn-ai-beam::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(90deg, #00FFFF, #007BFF, #8A2BE2, #00FFFF);
            background-size: 200% 100%;
            animation: border-beam 3s linear infinite;
            filter: blur(2px);
            z-index: 1;
        }

        .btn-ai-beam::after {
            content: '';
            position: absolute;
            inset: 1px;
            background: white;
            border-radius: 0 49px 49px 0 !important;
            z-index: 2;
        }

        @keyframes border-beam {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        .btn-ai-beam:hover {
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.2) !important;
        }
    </style>
</button>