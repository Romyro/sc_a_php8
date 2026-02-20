10 0 v10
50 0 (|A|V50/)
20 4 (V20/)
30 4 (V30/)
40 4 if v120='' then REF(L(v10),"A"v50),fi
60 0 (|T|V60/)
130 4 (v130/)
150 2 v150
190 0 '-'mfn(5)
200 0 if v120<>'' then 'n'v10,fi
90 0 IF V120<>'' THEN 'INVENTARIOS',FI
100 0 v30," "v50
110 0 IF (V120<>'R') OR (V120<>'r') OR (V120<>'') THEN 'U'V120,FI
