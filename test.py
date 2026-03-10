import urllib.request
import json
req = urllib.request.Request('http://127.0.0.1:8000/api/v1/predict', data=b'{"event_lag1":15, "event_lag2":13, "event_lag3":11, "jumlah_kain": 100, "panjang_kain_m": 200, "days": 6}', headers={'Content-Type': 'application/json'})
print(json.dumps(json.loads(urllib.request.urlopen(req).read().decode()), indent=2))
