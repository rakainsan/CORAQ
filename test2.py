import urllib.request
import json
req = urllib.request.Request('http://localhost:5000/predict/rolling', data=b'{"events":[11,13,15], "days":6}', headers={'Content-Type': 'application/json'})
print(json.dumps(json.loads(urllib.request.urlopen(req).read().decode()), indent=2))
