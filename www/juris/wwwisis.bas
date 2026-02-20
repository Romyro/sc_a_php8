Attribute VB_Name = "WWWIDLL"
'WWWIsis Visual Basic declares
'--------------------------------------------------

'Return codes
Global Const WWWI_EXCODE_OK = 0
Global Const WWWI_EXCODE_SEARCH_SYNTAX = 3
Global Const WWWI_EXCODE_SEARCH_RUN = 4
Global Const WWWI_EXCODE_EMPTY = 7

'Global buffer
Global Const GLOBBUFF_SIZE = 64000
Global GlobBuff As String * GLOBBUFF_SIZE

'WWWISIS Declares
Declare Function WWWIsisFc Lib "wwwisis.dll" (ByVal Line_Parameters$, ByVal Output_Buffer$, ByVal Output_Size&) As Integer
Declare Function WWWIsisCallsFc Lib "wwwisis.dll" (ByVal Run_Parameters$, ByVal retcode%) As Integer
Declare Function CiParName Lib "wwwisis.dll" (ByVal Cip_Buffer$, ByVal Find_Name$, ByVal Cip_Name$) As Integer
Declare Function FileNameMinusExt Lib "wwwisis.dll" (ByVal File_Name$, ByVal Name_Len%) As Integer

'API declares
Declare Function OemToChar Lib "user32" Alias "OemToCharA" (ByVal lpszSrc As String, ByVal lpszDst As String) As Long
Declare Function OemToCharBuff Lib "user32" Alias "OemToCharBuffA" (ByVal lpszSrc As String, ByVal lpszDst As String, ByVal cchDstLength As Long) As Long
