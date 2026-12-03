A new speedtest on **{{ config('app.name') }}** was completed using **{{ $service }}**.

### Results
- **Server:** {{ $serverName }} (ID: {{ $serverId }})
- **ISP:** {{ $isp }}
- **Ping:** {{ $ping }}
- **Download:** {{ $download }}
- **Upload:** {{ $upload }}
@filled($packetLoss)
- **Packet Loss:** {{ $packetLoss }}%
@endfilled

### Links
@filled($speedtest_url)
- [View shared result]({{ $speedtest_url }})
@endfilled
- [View Dashboard]({{ $url }})
