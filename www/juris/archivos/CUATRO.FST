1 0 V01
10 0 IF V08<>'' THEN V01,V08,FI
2 0 v02^d,'-',v02^m'-',v02^f
3 0 v02^m'-',v02^f
4 0 v03
5 4 v04
6 0 "C"v07
8 0 IF V01:'CC' THEN 'camciv',fi,IF V01:'JQ' THEN 'todosqui',FI,IF V01:'JT' THEN 'todostri',FI
11 0 IF V01:'JC' THEN 'todosciv',fi,IF V01:'JP' THEN 'todospaz',FI,IF V01:'CT' THEN 'todoslab',FI
