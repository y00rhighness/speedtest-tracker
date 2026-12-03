**Deprecation Notice: The Gotify notification channel will stop working at the end of January 2026. Please migrate to Apprise which supports Gotify and many other services.**

**Speedtest Completed - #{{ $id }}**

A new speedtest on **{{ config('app.name') }}** was completed using **{{ $service }}**.

- **Server name:** {{ $serverName }}
- **Server ID:** {{ $serverId }}
- **ISP:** {{ $isp }}
- **Ping:** {{ $ping }}
- **Download:** {{ $download }}
- **Upload:** {{ $upload }}
@if(is_numeric($packetLoss))
- **Packet Loss:** {{ $packetLoss }} **%**
@endif
@filled($speedtest_url)
- **Shared result:** [{{ $speedtest_url }}]({{ $speedtest_url }})
@endfilled
- **URL:** [{{ $url }}]({{ $url }})
