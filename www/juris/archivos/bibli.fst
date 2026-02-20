10 0 v10
20 4 (V20/)
30 4 (V30/)
40 0 IF A(V190) THEN V30," "v50," "v60,FI,IF A(V60) THEN V30," "V50," "V190,FI
50 0 (|A|V50)
60 0 (|T|V60/)
70 0 IF (V70='N') OR (V70='n') THEN 'NO',FI
80 4 "p"v80^a,/v80^n
130 4 (v130/)
150 2 v150
190 0 '-'mfn(5)
200 0 if v120<>'' then 'n'v10,fi
90 0 IF V120<>'' THEN 'INVENTARIOS',FI
100 0 v30," "v50
110 0 IF (V120<>'R') OR (V120<>'r') OR (V120<>'') THEN 'U'V120,FI
120 0 IF (V180<>'') THEN 'R'V180,FI
