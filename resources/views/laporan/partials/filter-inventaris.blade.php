
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Filter Inventaris</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    .form-container {
      max-width: 1200px;
      margin: 50px auto;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .form-title {
      text-align: center;
      color: #2d3748;
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 30px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .form-flex {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      align-items: end;
      justify-content: space-between;
    }
    
    .form-group {
      flex: 1;
      min-width: 200px;
    }
    
    .form-group label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #374151;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .form-group label i {
      color: #667eea;
      font-size: 16px;
    }
    
    .form-group select {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      font-size: 14px;
      color: #374151;
      background: white;
      transition: all 0.3s ease;
      outline: none;
    }
    
    .form-group select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      transform: translateY(-1px);
    }
    
    .button-group {
      display: flex;
      gap: 12px;
      flex-shrink: 0;
    }
    
    .btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 12px 20px;
      border: none;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      position: relative;
      overflow: hidden;
    }
    
    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }
    
    .btn:hover::before {
      left: 100%;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
    
    .btn-secondary {
      background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
      color: #4a5568;
      border: 2px solid #e2e8f0;
    }
    
    .btn-secondary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      background: linear-gradient(135deg, #edf2f7 0%, #e2e8f0 100%);
    }
    
    .btn i {
      font-size: 16px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .form-flex {
        flex-direction: column;
      }
      
      .form-group {
        min-width: 100%;
      }
      
      .button-group {
        justify-content: center;
        width: 100%;
      }
      
      .btn {
        flex: 1;
        justify-content: center;
      }
    }
    
    /* Hover effects untuk select */
    .form-group select:hover {
      border-color: #cbd5e0;
    }
    
    /* Animation untuk form container */
    .form-container {
      animation: slideUp 0.6s ease;
    }
    
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>
    <form method="GET" action="{{ route('laporan.inventaris') }}">
      <div class="form-flex">
        <!-- Ruangan -->
        <div class="form-group">
          <label>
            <i class="fas fa-door-open"></i>
            Ruangan
          </label>
          <select name="ruangan_id">
            <option value="">-- Semua Ruangan --</option>
            @foreach($ruanganList as $r)
              <option value="{{ $r->nama }}" @selected($ruanganId==$r->nama)>
                {{ $r->nama }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Tahun -->
        <div class="form-group">
          <label>
            <i class="fas fa-calendar-alt"></i>
            Tahun Perolehan
          </label>
          <select name="tahun">
            <option value="">-- Semua Tahun --</option>
            @foreach($tahunList as $t)
              <option value="{{ $t }}" @selected($tahun==$t)>
                {{ $t }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Tombol -->
        <div class="button-group">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i>
            Filter
          </button>
          <a href="{{ route('laporan.inventaris') }}" class="btn btn-secondary">
            <i class="fas fa-undo"></i>
            Reset
          </a>
        </div>
      </div>
    </form>
</body>
