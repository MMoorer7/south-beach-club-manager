"""Run against a locally configured PHP/MySQL classroom database."""
import argparse
import http.cookiejar
import json
import urllib.request
import urllib.error
from datetime import date, timedelta
from uuid import uuid4

parser=argparse.ArgumentParser()
parser.add_argument('--base-url',default='http://127.0.0.1:8000')
args=parser.parse_args()
opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
token=''
created=[]
def request(entity,method='GET',body=None,record_id=None,expected=200,csrf=True):
    global token
    url=args.base_url.rstrip('/')+'/04_PHP_DATABASE_CONNECTION_AND_CRUD.php?entity='+entity
    if record_id is not None: url+='&id='+str(record_id)
    headers={'Content-Type':'application/json'}
    if csrf: headers['X-CSRF-Token']=token
    req=urllib.request.Request(url,data=json.dumps(body).encode() if body is not None else None,headers=headers,method=method)
    try:
        with opener.open(req,timeout=15) as response: status,payload=response.status,json.load(response)
    except urllib.error.HTTPError as error: status,payload=error.code,json.load(error)
    assert status==expected,(entity,method,status,payload)
    token=payload.get('csrf',token)
    return payload
def create(entity,body):
    record_id=request(entity,'POST',body,expected=201)['id']
    created.append((entity,record_id))
    return record_id
suffix=uuid4().hex[:8]
try:
    for entity in ['roles','customers','employees','sections','bottles','reservations','reservation_bottles','dashboard']:
        assert 'data' in request(entity)
    request('customers','POST',{'name':'Blocked','phone':'123','email':''},expected=403,csrf=False)
    customer=create('customers',{'name':'TEST Guest '+suffix,'phone':'334-555-0199','email':'test@example.com'})
    section=create('sections',{'name':'TEST Section '+suffix,'capacity':4,'price':'125.00'})
    bottle=create('bottles',{'name':'TEST Bottle '+suffix,'category':'Test','price':'100.00'})
    role=request('roles')['data'][0]['id']
    employee=create('employees',{'name':'TEST Staff '+suffix,'role_id':role,'phone':'','hourly_rate':'18.00','active':1})
    booking={'customer_id':customer,'section_id':section,'employee_id':employee,'event_date':str(date.today()+timedelta(days=1)),'guests':4,'status':'Booked','section_price':'125.00','notes':'Integration test'}
    reservation=create('reservations',booking)
    request('reservations','POST',booking,expected=422)
    request('reservations','POST',{**booking,'guests':5},expected=422)
    line=create('reservation_bottles',{'reservation_id':reservation,'bottle_id':bottle,'quantity':2,'unit_price':'100.00'})
    row=next(r for r in request('reservations')['data'] if int(r['id'])==reservation)
    assert float(row['total'])==325
    request('customers','DELETE',record_id=customer,expected=409)
    request('customers','PUT',{'name':'TEST Updated '+suffix,'phone':'334-555-0199','email':'test@example.com'},customer)
    assert any(r['name']=='TEST Updated '+suffix for r in request('customers')['data'])
    for entity,body,record_id in [
        ('employees',{'name':'TEST Staff '+suffix,'role_id':role,'phone':'','hourly_rate':'19.00','active':1},employee),
        ('sections',{'name':'TEST Section '+suffix,'capacity':6,'price':'150.00'},section),
        ('bottles',{'name':'TEST Bottle '+suffix,'category':'Test','price':'110.00'},bottle),
        ('reservations',{**booking,'status':'Checked in'},reservation),
        ('reservation_bottles',{'reservation_id':reservation,'bottle_id':bottle,'quantity':1,'unit_price':'100.00'},line)]: request(entity,'PUT',body,record_id)
    row=next(r for r in request('reservations')['data'] if int(r['id'])==reservation)
    assert float(row['section_price'])==125 and float(row['total'])==225
    request('sections','PUT',{'name':'TEST Section '+suffix,'capacity':2,'price':'150.00'},section,expected=422)
    request('customers','POST',{'name':'','phone':'','email':'bad'},expected=422)
    print('PASS: real API reads, CSRF, CRUD, quotes, conflicts, capacity, and foreign-key restrictions')
finally:
    for entity,record_id in reversed(created):
        try: request(entity,'DELETE',record_id=record_id)
        except Exception as error: print('Cleanup needed:',entity,record_id,str(error))
