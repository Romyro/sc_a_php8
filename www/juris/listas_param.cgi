'db=',if v106='1' then 'archivos/lista',fi,
if v106='2' then 'archivos/dos',fi,
if v106='3' then 'archivos/tres',fi,
if v106='4' then 'archivos/cuatro',fi,/
'prolog=@inicio.pft',/
'bool=',IF (V102='') AND (V103='') THEN @bool1.pft,fi,
IF (V102<>'') OR (V103<>'') THEN 
IF (V102<>'') AND (V103='') AND (V105='') THEN @bool2.pft,fi,
IF (V102='') AND (V103<>'') AND (V105='') THEN @bool3.pft,fi,
IF (V102<>'') AND (V103<>'') AND (V105='') THEN @bool4.pft,fi,
IF (V102<>'') AND (V103='') AND (V105<>'') THEN @bool5.pft,fi,
IF (V102='') AND (V103<>'') AND (V105<>'') THEN @bool6.pft,fi,
IF (V102<>'') AND (V103<>'') AND (V105<>'') THEN @bool7.pft,fi,fi,/
'gizmo=archivos/html',/
'uctab=isisuc.tab',/
'pft=',if (v104='camciv') or (v104='todosfa') or (v104='todosqui') or (v104='todostri') or (v104='todoslab') or (v104='todospaz') or (v104='todosciv') or (v104='SC') or (v102<>'') or (v103<>'') then '@listas1.pft',else '@listas.pft',fi,/
'epilog=@fin.pft'

